<?php
/* ------------------------------------------------------------------
   History page helper functions
   Only used by History partials — safe, isolated, touches nothing else
   ------------------------------------------------------------------ */

/**
 * Safely decode JSON content from a page_sections row
 * Handles dirty data, control characters and malformed JSON
 */
function history_decode_content(string $content): array
{
    if (empty($content)) {
        return [];
    }

    // Strip control characters
    $clean = preg_replace(
        '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/',
        '',
        $content
    );

    $decoded = json_decode($clean, true);

    return is_array($decoded) ? $decoded : [];
}