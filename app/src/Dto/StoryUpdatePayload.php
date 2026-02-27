<?php

namespace App\Dto;

final class StoryUpdatePayload
{
    public const TYPE_TEXT_FIELD = 'text_field';
    public const TYPE_HOMEPAGE_CONTENT = 'homepage_content';
    public const TYPE_DETAIL_CONTENT = 'detail_content';
    public const TYPE_HOMEPAGE_CARDS = 'homepage_cards';
    public const TYPE_DETAIL_HIGHLIGHTS = 'detail_highlights';
    public const TYPE_DETAIL_GALLERY = 'detail_gallery';

    public const UPLOAD_HERO_BACKGROUND = 'hero_background';
    public const UPLOAD_ABOUT_MAIN = 'about_main';
    public const UPLOAD_ABOUT_GALLERY_1 = 'about_gallery_1';
    public const UPLOAD_ABOUT_GALLERY_2 = 'about_gallery_2';
    public const UPLOAD_ABOUT_GALLERY_3 = 'about_gallery_3';
    public const UPLOAD_ABOUT_GALLERY_4 = 'about_gallery_4';
    public const UPLOAD_DETAIL_HERO = 'detail_hero';
    public const UPLOAD_DETAIL_MEDIA_LEFT = 'detail_media_left';
    public const UPLOAD_DETAIL_MEDIA_RIGHT = 'detail_media_right';

    public string $type;

    public ?string $sectionKey = null;
    public ?string $fieldKey = null;
    public ?string $fieldLabel = null;
    public ?string $value = null;

    /** @var list<array{sectionKey:string,fieldKey:string,fieldLabel:string,value:string}> */
    public array $fields = [];

    /** @var list<array{title:string,meta?:string,price?:string,time?:string,location?:string,href?:string,image?:string,uploadKey?:string}> */
    public array $cards = [];

    /** @var list<array{title:string,body:string,image?:string,uploadKey?:string}> */
    public array $highlights = [];

    /** @var list<array{caption:string,image?:string,uploadKey?:string}> */
    public array $gallery = [];

    /** @var array<string,StoryUpload> */
    public array $uploads = [];

    public function __construct(string $type)
    {
        $this->type = $type;
    }

    public function setField(string $sectionKey, string $fieldKey, string $value, ?string $label = null): self
    {
        $this->sectionKey = $sectionKey;
        $this->fieldKey = $fieldKey;
        $this->value = $value;
        $this->fieldLabel = $label;
        return $this;
    }

    public function addField(string $sectionKey, string $fieldKey, string $fieldLabel, string $value): self
    {
        $this->fields[] = [
            'sectionKey' => $sectionKey,
            'fieldKey' => $fieldKey,
            'fieldLabel' => $fieldLabel,
            'value' => $value,
        ];
        return $this;
    }

    public function addUpload(string $key, StoryUpload $upload): self
    {
        $this->uploads[$key] = $upload;
        return $this;
    }
}

final class StoryUpload
{
    public function __construct(
        public int $error = UPLOAD_ERR_NO_FILE,
        public int $size = 0,
        public string $tmpName = '',
        public string $originalName = '',
        public string $clientMime = '',
    ) {}
}