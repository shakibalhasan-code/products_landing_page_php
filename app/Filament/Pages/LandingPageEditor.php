<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

class LandingPageEditor extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-paint-brush';
    protected static ?string $navigationLabel = 'Landing Page';
    protected static ?string $navigationGroup = 'Landing Page';
    protected static ?int    $navigationSort  = 1;
    protected static string  $view            = 'filament.pages.landing-page-editor';

    // ── Form state ────────────────────────────────────────────────────
    public array $hero        = [];
    public array $timer       = [];
    public array $why_buy     = [];
    public array $trust       = [];
    public array $contact_bar = [];
    public array $order_form  = [];

    // ── Boot ──────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->hero        = $this->load('lp_hero');
        $this->timer       = $this->load('lp_timer');
        $this->why_buy     = $this->load('lp_why_buy');
        $this->trust       = $this->load('lp_trust');
        $this->contact_bar = $this->load('lp_contact_bar');
        $this->order_form  = $this->load('lp_order_form');

        $this->form->fill([
            'hero'        => $this->hero,
            'timer'       => $this->timer,
            'why_buy'     => $this->why_buy,
            'trust'       => $this->trust,
            'contact_bar' => $this->contact_bar,
            'order_form'  => $this->order_form,
        ]);
    }

    private function load(string $key): array
    {
        $row = Setting::where('key_name', $key)->first();
        return $row ? (json_decode($row->value, true) ?? []) : [];
    }

    // ── Form schema ───────────────────────────────────────────────────
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Landing Page Editor')
                    ->tabs([

                        // ── TAB 1: Hero ───────────────────────────────
                        Forms\Components\Tabs\Tab::make('🎯 Hero')
                            ->schema([
                                Forms\Components\Toggle::make('hero.enabled')
                                    ->label('Show Hero Section')
                                    ->default(true),
                                Forms\Components\TextInput::make('hero.heading')
                                    ->label('Main Heading')
                                    ->required(),
                                Forms\Components\TextInput::make('hero.badge_text')
                                    ->label('Badge / Sub-heading text'),
                                Forms\Components\TextInput::make('hero.video_url')
                                    ->label('YouTube / Video URL (leave blank to use product image)')
                                    ->url()
                                    ->placeholder('https://www.youtube.com/watch?v=...'),
                                Forms\Components\TextInput::make('hero.regular_price_label')
                                    ->label('Regular Price Label'),
                                Forms\Components\TextInput::make('hero.discount_price_label')
                                    ->label('Discount Price Label'),
                                Forms\Components\TextInput::make('hero.cta_text')
                                    ->label('CTA Button Text'),
                                Forms\Components\TextInput::make('hero.sort')
                                    ->label('Section Order (position)')
                                    ->numeric()
                                    ->default(1),
                            ]),

                        // ── TAB 2: Countdown Timer ────────────────────
                        Forms\Components\Tabs\Tab::make('⏱ Timer')
                            ->schema([
                                Forms\Components\Toggle::make('timer.enabled')
                                    ->label('Show Countdown Timer')
                                    ->default(true),
                                Forms\Components\DateTimePicker::make('timer.deadline')
                                    ->label('Offer Deadline')
                                    ->seconds(false)
                                    ->required(),
                                Forms\Components\TextInput::make('timer.sort')
                                    ->label('Section Order (position)')
                                    ->numeric()
                                    ->default(2),
                            ]),

                        // ── TAB 3: Why Buy ────────────────────────────
                        Forms\Components\Tabs\Tab::make('✅ Why Buy')
                            ->schema([
                                Forms\Components\Toggle::make('why_buy.enabled')
                                    ->label('Show "Why Buy" Section')
                                    ->default(true),
                                Forms\Components\TextInput::make('why_buy.heading')
                                    ->label('Section Heading'),
                                Forms\Components\Textarea::make('why_buy.intro')
                                    ->label('Intro / Description text')
                                    ->rows(3),
                                Forms\Components\Repeater::make('why_buy.items')
                                    ->label('Bullet Points')
                                    ->schema([
                                        Forms\Components\Textarea::make('text')
                                            ->label('Point')
                                            ->rows(2)
                                            ->required(),
                                    ])
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => \Str::limit($state['text'] ?? '', 60))
                                    ->addActionLabel('+ Add Point')
                                    ->defaultItems(0),
                                Forms\Components\TextInput::make('why_buy.price_callout')
                                    ->label('Price Callout (e.g. ১ কেজি ৯০০ টাকা মাত্র)'),
                                Forms\Components\TextInput::make('why_buy.cta_text')
                                    ->label('CTA Button Text'),
                                Forms\Components\TextInput::make('why_buy.sort')
                                    ->label('Section Order (position)')
                                    ->numeric()
                                    ->default(3),
                            ]),

                        // ── TAB 4: Trust / Why Us ─────────────────────
                        Forms\Components\Tabs\Tab::make('🏆 Trust')
                            ->schema([
                                Forms\Components\Toggle::make('trust.enabled')
                                    ->label('Show "Why Buy From Us" Section')
                                    ->default(true),
                                Forms\Components\TextInput::make('trust.heading')
                                    ->label('Section Heading'),
                                Forms\Components\Repeater::make('trust.items')
                                    ->label('Trust Points')
                                    ->schema([
                                        Forms\Components\Textarea::make('text')
                                            ->label('Point')
                                            ->rows(2)
                                            ->required(),
                                    ])
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => \Str::limit($state['text'] ?? '', 60))
                                    ->addActionLabel('+ Add Point')
                                    ->defaultItems(0),
                                Forms\Components\TextInput::make('trust.sort')
                                    ->label('Section Order (position)')
                                    ->numeric()
                                    ->default(4),
                            ]),

                        // ── TAB 5: Contact Bar ────────────────────────
                        Forms\Components\Tabs\Tab::make('📞 Contact Bar')
                            ->schema([
                                Forms\Components\Toggle::make('contact_bar.enabled')
                                    ->label('Show Contact Bar')
                                    ->default(true),
                                Forms\Components\TextInput::make('contact_bar.text')
                                    ->label('Contact Bar Text (phone number comes from Settings)'),
                                Forms\Components\TextInput::make('contact_bar.sort')
                                    ->label('Section Order (position)')
                                    ->numeric()
                                    ->default(5),
                            ]),

                        // ── TAB 6: Order Form ─────────────────────────
                        Forms\Components\Tabs\Tab::make('🛒 Order Form')
                            ->schema([
                                Forms\Components\Toggle::make('order_form.enabled')
                                    ->label('Show Order Form Section')
                                    ->default(true),
                                Forms\Components\TextInput::make('order_form.heading')
                                    ->label('Section Heading'),
                                Forms\Components\TextInput::make('order_form.sort')
                                    ->label('Section Order (position)')
                                    ->numeric()
                                    ->default(6),
                            ]),

                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('');
    }

    // ── Save ──────────────────────────────────────────────────────────
    public function save(): void
    {
        $data = $this->form->getState();

        $map = [
            'lp_hero'        => $data['hero']        ?? [],
            'lp_timer'       => $data['timer']        ?? [],
            'lp_why_buy'     => $data['why_buy']      ?? [],
            'lp_trust'       => $data['trust']        ?? [],
            'lp_contact_bar' => $data['contact_bar']  ?? [],
            'lp_order_form'  => $data['order_form']   ?? [],
        ];

        foreach ($map as $key => $value) {
            Setting::updateOrCreate(
                ['key_name' => $key],
                ['value' => json_encode($value)]
            );
        }

        Notification::make()
            ->title('Landing page saved successfully!')
            ->success()
            ->send();
    }
}
