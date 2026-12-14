<?php

namespace App\Support;

use App\Models\SupportMessage;
use DOMDocument;
use DOMElement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class SupportAttachmentPreviewer
{
    private const MAX_TEXT_PREVIEW_BYTES = 102400;

    private const MAX_DOCX_XML_BYTES = 5242880;

    private const MAX_DOCX_PREVIEW_CHARS = 30000;

    private const MAX_ZIP_PREVIEW_ENTRIES = 100;

    /**
     * Serve an attachment inline by default, return structured preview JSON on ?preview=1,
     * or force download only when ?download=1 is explicitly requested.
     */
    public function serve(Request $request, SupportMessage $message): BinaryFileResponse|JsonResponse
    {
        $disk = Storage::disk('local');
        $relativePath = (string) $message->attachment_path;

        abort_unless($message->hasAttachment() && $disk->exists($relativePath), 404);

        $fullPath = $disk->path($relativePath);

        if ($request->boolean('preview')) {
            return response()->json($this->buildPreviewPayload($message, $fullPath));
        }

        $mime = (string) ($message->attachment_mime ?? 'application/octet-stream');
        $filename = (string) $message->attachment_name;
        $safeFilename = $this->sanitizeHeaderFilename($filename);

        if ($request->boolean('download')) {
            return response()->download($fullPath, $filename, [
                'Content-Type' => $mime,
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.$safeFilename.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Build a structured preview payload safe to render in the browser modal without auto-downloading.
     *
     * @return array{
     *     name: string,
     *     mime: string,
     *     extension: string,
     *     human_size: string,
     *     kind: string,
     *     text: ?string,
     *     truncated: bool,
     *     entries: ?list<array{name: string, size: int, human_size: string, is_dir: bool}>,
     *     total_entries: ?int
     * }
     */
    public function buildPreviewPayload(SupportMessage $message, string $fullPath): array
    {
        $name = (string) $message->attachment_name;
        $mime = strtolower((string) ($message->attachment_mime ?? 'application/octet-stream'));
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        $base = [
            'name' => $name,
            'mime' => $mime,
            'extension' => $extension,
            'human_size' => $message->humanAttachmentSize(),
            'kind' => 'unsupported',
            'text' => null,
            'truncated' => false,
            'entries' => null,
            'total_entries' => null,
        ];

        if ($message->isImageAttachment() || in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            $base['kind'] = 'image';

            return $base;
        }

        if ($mime === 'application/pdf' || $extension === 'pdf') {
            $base['kind'] = 'pdf';

            return $base;
        }

        if (str_starts_with($mime, 'text/') || $extension === 'txt') {
            $preview = $this->extractTextPreview($fullPath);
            $base['kind'] = 'text';
            $base['text'] = $preview['text'];
            $base['truncated'] = $preview['truncated'];

            return $base;
        }

        if (
            $extension === 'docx'
            || $mime === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ) {
            $preview = $this->extractDocxPreview($fullPath);
            if ($preview !== null) {
                $base['kind'] = 'docx';
                $base['text'] = $preview['text'];
                $base['truncated'] = $preview['truncated'];
            }

            return $base;
        }

        if ($extension === 'zip' || in_array($mime, ['application/zip', 'application/x-zip-compressed'], true)) {
            $preview = $this->extractZipPreview($fullPath);
            if ($preview !== null) {
                $base['kind'] = 'zip';
                $base['entries'] = $preview['entries'];
                $base['total_entries'] = $preview['total_entries'];
                $base['truncated'] = $preview['truncated'];
            }

            return $base;
        }

        return $base;
    }

    /**
     * Read up to MAX_TEXT_PREVIEW_BYTES from a plain text file safely as UTF-8.
     *
     * @return array{text: string, truncated: bool}
     */
    private function extractTextPreview(string $fullPath): array
    {
        $fileSize = @filesize($fullPath);
        $raw = @file_get_contents($fullPath, false, null, 0, self::MAX_TEXT_PREVIEW_BYTES);

        if ($raw === false) {
            return ['text' => '', 'truncated' => false];
        }

        $utf8 = mb_scrub($raw, 'UTF-8');

        return [
            'text' => $utf8,
            'truncated' => is_int($fileSize) && $fileSize > self::MAX_TEXT_PREVIEW_BYTES,
        ];
    }

    /**
     * Extract readable paragraph text from a DOCX archive's word/document.xml safely.
     *
     * @return array{text: string, truncated: bool}|null
     */
    private function extractDocxPreview(string $fullPath): ?array
    {
        if (! class_exists(ZipArchive::class)) {
            return null;
        }

        $zip = new ZipArchive;
        if ($zip->open($fullPath) !== true) {
            return null;
        }

        try {
            $stat = $zip->statName('word/document.xml');
            if (! is_array($stat) || ($stat['size'] ?? 0) > self::MAX_DOCX_XML_BYTES) {
                return null;
            }

            $xmlContent = $zip->getFromName('word/document.xml');
            if (! is_string($xmlContent) || $xmlContent === '') {
                return null;
            }
        } finally {
            $zip->close();
        }

        $dom = new DOMDocument;
        $loaded = @$dom->loadXML($xmlContent, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        if (! $loaded) {
            return null;
        }

        $paragraphs = [];
        $nodes = $dom->getElementsByTagName('p');
        foreach ($nodes as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $line = trim(preg_replace('/\s+/', ' ', $node->textContent) ?? '');
            if ($line !== '') {
                $paragraphs[] = $line;
            }
        }

        $text = implode("\n\n", $paragraphs);
        $truncated = mb_strlen($text, 'UTF-8') > self::MAX_DOCX_PREVIEW_CHARS;

        if ($truncated) {
            $text = Str::substr($text, 0, self::MAX_DOCX_PREVIEW_CHARS);
        }

        return [
            'text' => $text,
            'truncated' => $truncated,
        ];
    }

    /**
     * Inspect archive entries inside a ZIP file without extracting anything to disk.
     *
     * @return array{entries: list<array{name: string, size: int, human_size: string, is_dir: bool}>, total_entries: int, truncated: bool}|null
     */
    private function extractZipPreview(string $fullPath): ?array
    {
        if (! class_exists(ZipArchive::class)) {
            return null;
        }

        $zip = new ZipArchive;
        if ($zip->open($fullPath) !== true) {
            return null;
        }

        $entries = [];
        $total = $zip->numFiles;

        try {
            $limit = min($total, self::MAX_ZIP_PREVIEW_ENTRIES);
            for ($index = 0; $index < $limit; $index++) {
                $stat = $zip->statIndex($index);
                if (! is_array($stat)) {
                    continue;
                }

                $entryName = (string) ($stat['name'] ?? '');
                $size = max(0, (int) ($stat['size'] ?? 0));
                $isDir = str_ends_with($entryName, '/');

                $entries[] = [
                    'name' => $entryName,
                    'size' => $size,
                    'human_size' => $isDir ? 'Folder' : $this->formatBytes($size),
                    'is_dir' => $isDir,
                ];
            }
        } finally {
            $zip->close();
        }

        return [
            'entries' => $entries,
            'total_entries' => $total,
            'truncated' => $total > self::MAX_ZIP_PREVIEW_ENTRIES,
        ];
    }

    /**
     * Sanitize a filename for safe inclusion in a Content-Disposition header.
     */
    private function sanitizeHeaderFilename(string $filename): string
    {
        $sanitized = preg_replace('/["\r\n\\\\]+/', '_', $filename) ?? 'lampiran';

        return trim($sanitized) !== '' ? $sanitized : 'lampiran';
    }

    /**
     * Format a byte count into a human-readable file size label.
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return "{$bytes} B";
        }

        if ($bytes < 1024 * 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return number_format($bytes / (1024 * 1024), 1).' MB';
    }
}
