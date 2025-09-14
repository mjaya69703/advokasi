<?php

namespace App\Filament\Resources\Aduans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AduansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('nama_pelapor')
                    ->label('Nama Pelapor')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('nim_pelapor')
                    ->label('NIM Pelapor')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('ditanganiOleh.name')
                    ->label('Ditangani Oleh')
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Dalam Proses' => 'info',
                        'Selesai' => 'success',
                        'Tertunda' => 'danger',
                        'Eskalasi Kampus' => 'gray',
                    })
                    ->sortable(),
                
                TextColumn::make('metode_lapor')
                    ->label('Metode Lapor')
                    ->toggleable(),
                
                TextColumn::make('channel_lapor')
                    ->label('Channel Lapor')
                    ->toggleable(),
                
                TextColumn::make('tanggal_mulai')
                    ->label('Tanggal Mulai Penanganan')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('tanggal_selesai')
                    ->label('Tanggal Selesai Penanganan')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('media_count')
                    ->label('Jumlah Media')
                    ->getStateUsing(fn ($record) => $record->media()->count())
                    ->toggleable(),
                
                TextColumn::make('is_anonim')
                    ->label('Anonim')
                    ->formatStateUsing(fn ($state) => $state ? 'Ya' : 'Tidak')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'danger')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('is_private')
                    ->label('Private')
                    ->formatStateUsing(fn ($state) => $state ? 'Ya' : 'Tidak')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'danger')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
                
                SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Dalam Proses' => 'Dalam Proses',
                        'Selesai' => 'Selesai',
                        'Tertunda' => 'Tertunda',
                        'Eskalasi Kampus' => 'Eskalasi Kampus',
                    ]),
                
                SelectFilter::make('metode_lapor')
                    ->label('Metode Lapor')
                    ->options([
                        'Online' => 'Online',
                        'Offline' => 'Offline',
                    ]),
                
                SelectFilter::make('channel_lapor')
                    ->label('Channel Lapor')
                    ->options([
                        'Whatsapp' => 'Whatsapp',
                        'Instagram' => 'Instagram',
                        'Discord' => 'Discord',
                        'Website' => 'Website',
                        'Lainnya' => 'Lainnya',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
