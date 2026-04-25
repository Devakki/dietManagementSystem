<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $modelLabel = 'Site Settings';

    protected static ?int $navigationSort = 100;

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Contact Information')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                Forms\Components\TextInput::make('whatsapp_number')
                                    ->label('WhatsApp Number')
                                    ->tel()
                                    ->placeholder('919023693794')
                                    ->helperText('Include country code without + (e.g., 919023693794)')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('phone_number')
                                    ->label('Phone Number')
                                    ->tel()
                                    ->placeholder('090236 93794')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('address')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('working_hours')
                                    ->label('Working Hours')
                                    ->placeholder('Monday - Saturday: 10:30 AM onwards')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        Forms\Components\Tabs\Tab::make('WhatsApp Settings')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Forms\Components\Toggle::make('show_whatsapp_button')
                                    ->label('Show WhatsApp Button')
                                    ->helperText('Display floating WhatsApp button on website')
                                    ->default(true)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('whatsapp_message_template')
                                    ->label('Pre-filled Message Template')
                                    ->placeholder("Hi, I'd like to book a consultation with Dt. Zalak Vaghasia")
                                    ->rows(3)
                                    ->helperText('This message will be pre-filled when users click WhatsApp button')
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make('Social Media')
                            ->icon('heroicon-o-share')
                            ->schema([
                                Forms\Components\TextInput::make('facebook_url')
                                    ->label('Facebook URL')
                                    ->url()
                                    ->placeholder('https://facebook.com/...')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('instagram_url')
                                    ->label('Instagram URL')
                                    ->url()
                                    ->placeholder('https://instagram.com/...')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('youtube_url')
                                    ->label('YouTube URL')
                                    ->url()
                                    ->placeholder('https://youtube.com/...')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('linkedin_url')
                                    ->label('LinkedIn URL')
                                    ->url()
                                    ->placeholder('https://linkedin.com/...')
                                    ->maxLength(255),
                            ])
                            ->columns(2),

                        Forms\Components\Tabs\Tab::make('Analytics & Tracking')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Forms\Components\TextInput::make('google_analytics_id')
                                    ->label('Google Analytics ID')
                                    ->placeholder('G-XXXXXXXXXX')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('meta_pixel_id')
                                    ->label('Meta Pixel ID')
                                    ->placeholder('XXXXXXXXXXXXXXX')
                                    ->maxLength(255),
                            ])
                            ->columns(2),

                        Forms\Components\Tabs\Tab::make('Feature Toggles')
                            ->icon('heroicon-o-adjustments-horizontal')
                            ->schema([
                                Forms\Components\Toggle::make('enable_booking')
                                    ->label('Enable Online Booking')
                                    ->default(true),
                                Forms\Components\Toggle::make('enable_lead_magnets')
                                    ->label('Enable Lead Magnets')
                                    ->default(true),
                                Forms\Components\Toggle::make('show_popup')
                                    ->label('Show Lead Capture Popup')
                                    ->default(true)
                                    ->reactive(),
                                Forms\Components\TextInput::make('popup_delay_seconds')
                                    ->label('Popup Delay (seconds)')
                                    ->numeric()
                                    ->default(30)
                                    ->minValue(5)
                                    ->maxValue(120)
                                    ->visible(fn ($get) => $get('show_popup')),
                            ])
                            ->columns(2),

                        Forms\Components\Tabs\Tab::make('Statistics')
                            ->icon('heroicon-o-chart-pie')
                            ->schema([
                                Forms\Components\TextInput::make('total_clients')
                                    ->label('Total Clients Served')
                                    ->numeric()
                                    ->default(500)
                                    ->helperText('Displayed on website'),
                                Forms\Components\TextInput::make('rating')
                                    ->label('Rating (0-5)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(5)
                                    ->step(0.1)
                                    ->default(5.0),
                                Forms\Components\TextInput::make('total_reviews')
                                    ->label('Total Reviews')
                                    ->numeric()
                                    ->default(91),
                            ])
                            ->columns(3),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('whatsapp_number')
                    ->label('WhatsApp')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone_number')
                    ->label('Phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\IconColumn::make('show_whatsapp_button')
                    ->label('WhatsApp Button')
                    ->boolean(),
                Tables\Columns\TextColumn::make('total_clients')
                    ->label('Clients')
                    ->numeric(),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Disable bulk delete
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditSiteSetting::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        // Prevent creating multiple records (singleton)
        return false;
    }
}
