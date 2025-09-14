<?php

namespace App\Filament\Resources\Aduans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;

class AduanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('ditangani_oleh')
                    ->label('Ditangani Oleh')
                    ->relationship('ditanganiOleh', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nama_pelapor')
                    ->label('Nama Pelapor')
                    ->placeholder('Masukkan nama lengkap pelapor')
                    ->maxLength(255),
                
                TextInput::make('nim_pelapor')
                    ->label('NIM Pelapor')
                    ->placeholder('Contoh: 2021110001')
                    ->maxLength(255),
                
                Textarea::make('saran')
                    ->label('Saran')
                    ->placeholder('Berikan saran untuk perbaikan (opsional)')
                    ->rows(3),
                
                Textarea::make('keluhan')
                    ->label('Keluhan')
                    ->placeholder('Jelaskan keluhan atau masalah yang dialami secara detail')
                    ->required()
                    ->rows(4),
                
                DatePicker::make('tanggal_mulai')
                    ->label('Tanggal Mulai Penanganan')
                    ->helperText('Tanggal mulai eksekusi penanganan aduan'),
                
                DatePicker::make('tanggal_selesai')
                    ->label('Tanggal Selesai Penanganan')
                    ->helperText('Target atau tanggal selesai penanganan aduan'),
                
                Select::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Dalam Proses' => 'Dalam Proses',
                        'Selesai' => 'Selesai',
                        'Tertunda' => 'Tertunda',
                        'Eskalasi Kampus' => 'Eskalasi Kampus',
                    ])
                    ->default('Pending')
                    ->required(),
                
                Select::make('metode_lapor')
                    ->label('Metode Lapor')
                    ->options([
                        'Online' => 'Online',
                        'Offline' => 'Offline',
                    ])
                    ->default('Online')
                    ->required(),
                
                Select::make('channel_lapor')
                    ->label('Channel Lapor')
                    ->options([
                        'Whatsapp' => 'Whatsapp',
                        'Instagram' => 'Instagram',
                        'Discord' => 'Discord',
                        'Website' => 'Website',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->default('Lainnya')
                    ->required(),
                
                Textarea::make('detail_solusi')
                    ->label('Detail Solusi')
                    ->placeholder('Jelaskan solusi atau langkah penanganan yang dilakukan')
                    ->rows(4),
                
                Toggle::make('is_anonim')
                    ->label('Anonim')
                    ->default(true),
                
                Toggle::make('is_private')
                    ->label('Private')
                    ->default(true),

                Repeater::make('media')
                    ->label('Media/Lampiran (Opsional)')
                    ->relationship('media')
                    ->schema([
                        FileUpload::make('media')
                            ->label('File Media')
                            ->directory('aduan-media')
                            ->acceptedFileTypes(['image/*', 'application/pdf', 'video/*'])
                            ->maxSize(10240) // 10MB
                            ->helperText('Format yang didukung: Gambar, PDF, Video (Maks. 10MB)')
                            ->required(),
                    ])
                    ->collapsible()
                    ->cloneable()
                    ->reorderable()
                    ->addActionLabel('Tambah Media')
                    ->helperText('Lampirkan bukti pendukung seperti screenshot, dokumen, atau video (opsional)')
                    ->minItems(0)
                    ->maxItems(10),
            ]);
    }
}
