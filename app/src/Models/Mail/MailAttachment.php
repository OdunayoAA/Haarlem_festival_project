<?php

namespace App\Models\Mail;

final class MailAttachment
{
    public function __construct(
        public readonly string $fileName,
        public readonly string $mimeType,
        public readonly string $content,
    ) {}
}
