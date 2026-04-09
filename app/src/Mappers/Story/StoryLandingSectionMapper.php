<?php

namespace App\Mappers\Story;

use App\Models\Admin\Story\StoryGalleryImageInput;
use App\Models\Admin\Story\StoryLandingAboutInput;
use App\Models\Admin\Story\StoryLandingCardsInput;
use App\Models\Admin\Story\StoryLandingHeroInput;
use App\Models\Admin\Story\StoryLandingInfoInput;
use App\Models\Admin\Story\StoryLandingPageInput;
use App\Models\Database\Content\PageSection;
use App\Models\Public\Page\StoryLandingAboutContent;
use App\Models\Public\Page\StoryLandingCardsContent;
use App\Models\Public\Page\StoryLandingHeroContent;
use App\Models\Public\Page\StoryLandingInfoContent;

final class StoryLandingSectionMapper
{
    /**
     * @param array<string, PageSection> $sections
     */
    public function toInput(array $sections): StoryLandingPageInput
    {
        return new StoryLandingPageInput(
            $this->hero($sections['hero_banner']),
            $this->about($sections['about_section']),
            $this->info($sections['story_info']),
            $this->cards($sections['story_cards']),
        );
    }

    private function hero(PageSection $section): StoryLandingHeroInput
    {
        $content = StoryLandingHeroContent::fromPayload($this->payload($section->content));
        return new StoryLandingHeroInput(trim((string) ($section->title ?? '')), trim((string) ($section->imageUrl ?? '')), $content->eyebrow, $content->subline, $content->subtitle, $content->imageAlt);
    }

    private function about(PageSection $section): StoryLandingAboutInput
    {
        $content = StoryLandingAboutContent::fromPayload($this->payload($section->content));
        return new StoryLandingAboutInput(trim((string) ($section->title ?? '')), trim((string) ($section->subtitle ?? '')), trim((string) ($section->labelText ?? '')), $content->body, trim((string) ($section->buttonText ?? '')), trim((string) ($section->buttonUrl ?? '')), trim((string) ($section->imageUrl ?? '')), $content->imageCardLabel, $content->imageAlt);
    }

    private function info(PageSection $section): StoryLandingInfoInput
    {
        $content = StoryLandingInfoContent::fromPayload($this->payload($section->content));
        return new StoryLandingInfoInput($content->expectTitle, $content->expectBody, $content->budgetTitle, $content->budgetBody, $content->buttonLabel, $content->buttonHref, new StoryGalleryImageInput($content->galleryImage1, $content->galleryImage1Alt), new StoryGalleryImageInput($content->galleryImage2, $content->galleryImage2Alt), new StoryGalleryImageInput($content->galleryImage3, $content->galleryImage3Alt), new StoryGalleryImageInput($content->galleryImage4, $content->galleryImage4Alt));
    }

    private function cards(PageSection $section): StoryLandingCardsInput
    {
        $content = StoryLandingCardsContent::fromPayload($this->payload($section->content));
        return new StoryLandingCardsInput(trim((string) ($section->title ?? '')), $content->introBody, $content->filtersLabel, $content->allFilterLabel, $content->timeLabel, $content->locationLabel, $content->cardActionLabel, $content->bottomCtaEyebrow, $content->bottomCtaTitle, $content->bottomCtaBody, $content->bottomCtaButtonLabel, $content->bottomCtaButtonHref);
    }

    /**
     * @param array<string, PageSection> $sections
     */
    public function apply(array $sections, StoryLandingPageInput $input, callable $store): void
    {
        $this->applyHero($sections['hero_banner'], $input->hero, $store);
        $this->applyAbout($sections['about_section'], $input->about, $store);
        $this->applyInfo($sections['story_info'], $input->info, $store);
        $this->applyCards($sections['story_cards'], $input->cards);
    }

    private function applyHero(PageSection $section, StoryLandingHeroInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
        $section->content = $this->json(['eyebrow' => $input->eyebrow, 'subline' => $input->subline, 'subtitle' => $input->subtitle, 'imageAlt' => $input->imageAlt]);
    }

    private function applyAbout(PageSection $section, StoryLandingAboutInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->subtitle = $this->nullable($input->subtitle);
        $section->label_text = $this->nullable($input->labelText);
        $section->button_text = $this->nullable($input->buttonText);
        $section->button_url = $this->nullable($input->buttonUrl);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
        $section->content = $this->json(['body' => $input->body, 'imageCardLabel' => $input->imageCardLabel, 'imageAlt' => $input->imageAlt]);
    }

    private function applyInfo(PageSection $section, StoryLandingInfoInput $input, callable $store): void
    {
        $section->content = $this->json([
            'expectTitle' => $input->expectTitle,
            'expectBody' => $input->expectBody,
            'budgetTitle' => $input->budgetTitle,
            'budgetBody' => $input->budgetBody,
            'buttonLabel' => $input->buttonLabel,
            'buttonHref' => $input->buttonHref,
            'galleryImage1' => $store($input->galleryImageOne->imageUrl, $input->galleryImageOne->imageUpload),
            'galleryImage1Alt' => $input->galleryImageOne->altText,
            'galleryImage2' => $store($input->galleryImageTwo->imageUrl, $input->galleryImageTwo->imageUpload),
            'galleryImage2Alt' => $input->galleryImageTwo->altText,
            'galleryImage3' => $store($input->galleryImageThree->imageUrl, $input->galleryImageThree->imageUpload),
            'galleryImage3Alt' => $input->galleryImageThree->altText,
            'galleryImage4' => $store($input->galleryImageFour->imageUrl, $input->galleryImageFour->imageUpload),
            'galleryImage4Alt' => $input->galleryImageFour->altText,
        ]);
    }

    private function applyCards(PageSection $section, StoryLandingCardsInput $input): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->json([
            'introBody' => $input->introBody,
            'filtersLabel' => $input->filtersLabel,
            'allFilterLabel' => $input->allFilterLabel,
            'timeLabel' => $input->timeLabel,
            'locationLabel' => $input->locationLabel,
            'cardActionLabel' => $input->cardActionLabel,
            'bottomCtaEyebrow' => $input->bottomCtaEyebrow,
            'bottomCtaTitle' => $input->bottomCtaTitle,
            'bottomCtaBody' => $input->bottomCtaBody,
            'bottomCtaButtonLabel' => $input->bottomCtaButtonLabel,
            'bottomCtaButtonHref' => $input->bottomCtaButtonHref,
        ]);
    }

    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function json(array $payload): string
    {
        return (string) json_encode($payload, JSON_UNESCAPED_SLASHES);
    }

    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
