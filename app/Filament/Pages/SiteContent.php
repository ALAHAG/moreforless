<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SiteContent extends Page
{
    protected string $view = 'filament.pages.site-content';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Site content';

    /**
     * Setting keys contain literal dots ('contact.email'), but Filament treats a
     * dot in a field name as nested state. Field names therefore use '__' and
     * are translated back on save.
     */
    private const SEPARATOR = '__';

    /** Settings whose value is a list rather than a scalar. */
    private const PARAGRAPH_KEYS = ['about.paragraphs'];

    /** @var array<string, mixed> */
    public array $data = [];

    public function mount(): void
    {
        $state = [];

        foreach (Setting::map() as $key => $value) {
            if (in_array($key, self::PARAGRAPH_KEYS, true)) {
                $value = collect($value ?? [])->map(fn ($text) => ['text' => $text])->all();
            }

            $state[static::toFieldName($key)] = $value;
        }

        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()
                    ->columnSpanFull()
                    // Cascades to every field: viewers get a read-only screen.
                    ->disabled(! static::userCanEdit())
                    ->tabs([
                        Tab::make('Launch')
                            ->badge(fn () => setting('site.coming_soon', false) ? 'holding page live' : null)
                            ->schema([
                                Toggle::make($this->f('site.coming_soon'))
                                    ->label('Hold the site behind a launch page')
                                    ->helperText('Visitors see the countdown page; every other page redirects to it. Signed-in staff always see the real site, so you can keep building. Switch this off to go live — no deploy needed.')
                                    ->columnSpanFull(),

                                TextInput::make($this->f('site.launch_at'))
                                    ->label('Launch date and time')
                                    ->placeholder('2026-08-31 23:59')
                                    ->helperText('Melbourne time. Leave blank to hide the countdown but keep the page.')
                                    ->columnSpanFull(),

                                Toggle::make($this->f('site.auto_launch'))
                                    ->label('Go live automatically at that time')
                                    ->helperText('Off by default. Left off, the countdown reaches zero and the page stays up until you switch the hold off yourself — so a half-filled catalogue never goes live on its own.')
                                    ->columnSpanFull(),

                                TextInput::make($this->f('coming_soon.eyebrow'))->label('Small label'),
                                TextInput::make($this->f('coming_soon.footnote'))->label('Footnote'),
                                TextInput::make($this->f('coming_soon.heading'))->label('Heading')->columnSpanFull(),
                                Textarea::make($this->f('coming_soon.body'))->label('Text')->rows(3)->columnSpanFull(),
                            ])
                            ->columns(2),

                        Tab::make('Brand')->schema([
                            TextInput::make($this->f('site.name'))->label('Site name')->required(),
                            TextInput::make($this->f('site.tagline'))->label('Tagline'),
                            FileUpload::make($this->f('site.logo'))
                                ->label('Logo')
                                ->helperText('Transparent PNG or WebP. Without one, the site shows a text wordmark.')
                                ->image()
                                // SVG excluded deliberately: it can carry script.
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                ->disk(config('site.media_disk'))
                                ->directory('site')
                                ->visibility('public')
                                ->maxSize(4096),
                        ])->columns(2),

                        Tab::make('Contact')->schema([
                            TextInput::make($this->f('contact.email'))->label('Email')->email()
                                ->helperText('Contact form submissions are sent here.'),
                            TextInput::make($this->f('contact.phone'))->label('Phone'),
                            TextInput::make($this->f('contact.location'))->label('Address shown on the site')
                                ->columnSpanFull(),
                            TextInput::make($this->f('contact.map_url'))->label('Google Maps link')
                                ->helperText('The address becomes a link when this is set.')
                                ->columnSpanFull(),

                            TextInput::make($this->f('contact.street'))->label('Street address')
                                ->helperText('These four feed the structured data Google uses for local results.'),
                            TextInput::make($this->f('contact.locality'))->label('Suburb'),
                            TextInput::make($this->f('contact.region'))->label('State'),
                            TextInput::make($this->f('contact.postcode'))->label('Postcode'),

                            TextInput::make($this->f('contact_section.eyebrow'))->label('Section label'),
                            TextInput::make($this->f('contact_section.heading'))->label('Section heading'),
                            Textarea::make($this->f('contact_section.intro'))->label('Section intro')->rows(2)->columnSpanFull(),
                        ])->columns(2),

                        Tab::make('Social')->schema([
                            TextInput::make($this->f('social.facebook'))->label('Facebook URL')->url(),
                            TextInput::make($this->f('social.instagram'))->label('Instagram URL')->url(),
                            TextInput::make($this->f('social.tiktok'))->label('TikTok URL')->url(),
                            TextInput::make($this->f('follow.eyebrow'))->label('Section label'),
                            TextInput::make($this->f('follow.heading'))->label('Section heading'),
                            TextInput::make($this->f('follow.cta_label'))->label('Button text'),
                            Textarea::make($this->f('follow.body'))->label('Section text')->rows(2)->columnSpanFull(),
                        ])->columns(2),

                        Tab::make('Hero fallback')
                            ->badge('mobile')
                            ->schema([
                                TextInput::make($this->f('hero.headline_primary'))->label('Headline (coloured line)'),
                                TextInput::make($this->f('hero.headline_secondary'))->label('Headline (second line)'),
                                Textarea::make($this->f('hero.intro'))->label('Intro')->rows(2)->columnSpanFull(),
                                TextInput::make($this->f('hero.cta_primary_label'))->label('Button text'),
                                TextInput::make($this->f('hero.cta_primary_url'))->label('Button link'),
                                TextInput::make($this->f('hero.cta_secondary_label'))->label('Second button text'),
                                TextInput::make($this->f('hero.cta_secondary_url'))->label('Second button link'),
                                TextInput::make($this->f('hero.strip'))->label('Strip line')->columnSpanFull(),
                            ])
                            ->columns(2),

                        Tab::make('Sections')->schema([
                            TextInput::make($this->f('categories_section.eyebrow'))->label('Range: label'),
                            TextInput::make($this->f('categories_section.heading'))->label('Range: heading'),
                            Textarea::make($this->f('categories_section.intro'))->label('Range: intro')->rows(2)->columnSpanFull(),

                            TextInput::make($this->f('statement.heading'))->label('Statement: heading')->columnSpanFull(),
                            Textarea::make($this->f('statement.body'))->label('Statement: text')->rows(3)->columnSpanFull(),
                            TextInput::make($this->f('statement.footnote'))->label('Statement: footnote')->columnSpanFull(),

                            TextInput::make($this->f('about.eyebrow'))->label('About: label'),
                            TextInput::make($this->f('about.heading'))->label('About: heading'),
                            Repeater::make($this->f('about.paragraphs'))
                                ->label('About: paragraphs')
                                ->schema([Textarea::make('text')->hiddenLabel()->rows(3)->required()])
                                ->columnSpanFull()
                                ->reorderable(),
                            TextInput::make($this->f('about.badge'))->label('About: closing badge')->columnSpanFull(),
                        ])->columns(2),

                        Tab::make('Why us')->schema([
                            TextInput::make($this->f('values.eyebrow'))->label('Label'),
                            TextInput::make($this->f('values.heading'))->label('Heading'),
                            Repeater::make($this->f('values.cards'))
                                ->label('Cards')
                                ->schema([
                                    Select::make('icon')
                                        ->options([
                                            'tag' => 'Tag',
                                            'users' => 'People',
                                            'sparkles' => 'Sparkles',
                                            'shopping-bag' => 'Shopping bag',
                                            'heart' => 'Heart',
                                            'truck' => 'Delivery',
                                            'shield-check' => 'Shield',
                                            'star' => 'Star',
                                        ])
                                        ->required()
                                        ->native(false),
                                    TextInput::make('title')->required(),
                                    Textarea::make('description')->rows(2)->required()->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->columnSpanFull()
                                ->reorderable(),
                        ])->columns(2),

                        Tab::make('WhatsApp')->schema([
                            Toggle::make($this->f('whatsapp.enabled'))
                                ->label('Show the floating WhatsApp button')
                                ->default(true)
                                ->columnSpanFull(),

                            TextInput::make($this->f('whatsapp.number'))
                                ->label('WhatsApp number')
                                ->tel()
                                ->placeholder('+61 400 000 000')
                                ->helperText('Include the country code. The button stays hidden until this is filled in.'),

                            TextInput::make($this->f('whatsapp.label'))
                                ->label('Button label')
                                ->helperText('Read out by screen readers and shown on hover.'),

                            Textarea::make($this->f('whatsapp.message'))
                                ->label('Pre-filled message')
                                ->rows(2)
                                ->helperText('Text the chat opens with. Leave blank for an empty message.')
                                ->columnSpanFull(),
                        ])->columns(2),

                        Tab::make('Store visit')->schema([
                            Toggle::make($this->f('store.enabled'))
                                ->label('Show the "visit us in store" band')
                                ->default(true)
                                ->columnSpanFull(),

                            TextInput::make($this->f('store.eyebrow'))->label('Small label'),
                            TextInput::make($this->f('store.heading'))->label('Heading'),
                            Textarea::make($this->f('store.body'))->label('Text')->rows(3)->columnSpanFull(),
                            TextInput::make($this->f('store.hours'))
                                ->label('Opening hours')
                                ->placeholder('Saturdays & Sundays, 7am – 2pm')
                                ->helperText('Hidden when left blank.'),
                            TextInput::make($this->f('store.cta_label'))->label('Button text'),
                        ])
                            ->columns(2),

                        Tab::make('Shop')->schema([
                            Radio::make($this->f('shop.discount_badge_format'))
                                ->label('Discount badge')
                                ->options([
                                    'percent' => 'Percentage — "-25%"',
                                    'amount' => 'Amount — "Save $10.00"',
                                    'both' => 'Both — "-25% · Save $10.00"',
                                ])
                                ->helperText('A badge appears whenever a product has a "was" price higher than its price.')
                                ->default('percent'),

                            Toggle::make($this->f('shop.show_compare_at_price'))
                                ->label('Show the original price struck through')
                                ->default(true),
                        ])->columns(2),

                        Tab::make('SEO')->schema([
                            TextInput::make($this->f('seo.title'))->label('Page title')->columnSpanFull(),
                            Textarea::make($this->f('seo.description'))
                                ->label('Meta description')
                                ->rows(3)
                                ->maxLength(160)
                                ->helperText('Around 155 characters works best.')
                                ->columnSpanFull(),
                        ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(static::userCanEdit(), 403);

        $values = [];

        foreach ($this->form->getState() as $field => $value) {
            $key = static::toSettingKey($field);

            if (in_array($key, self::PARAGRAPH_KEYS, true)) {
                $value = collect($value ?? [])->pluck('text')->filter()->values()->all();
            }

            $values[$key] = $value;
        }

        Setting::putMany($values);

        Notification::make()
            ->success()
            ->title('Site content saved')
            ->send();
    }

    protected function getHeaderActions(): array
    {
        if (! static::userCanEdit()) {
            return [];
        }

        return [
            Action::make('save')
                ->label('Save changes')
                ->action('save'),
        ];
    }

    /** Viewers may read the settings screen but not save it. */
    public static function userCanEdit(): bool
    {
        return auth()->user()?->canManageContent() ?? false;
    }

    private function f(string $key): string
    {
        return static::toFieldName($key);
    }

    private static function toFieldName(string $key): string
    {
        return str_replace('.', self::SEPARATOR, $key);
    }

    private static function toSettingKey(string $field): string
    {
        return str_replace(self::SEPARATOR, '.', $field);
    }
}
