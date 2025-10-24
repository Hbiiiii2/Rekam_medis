<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemeriksaanResource\Pages;
use App\Filament\Resources\PemeriksaanResource\RelationManagers;
use App\Models\Pemeriksaan;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class PemeriksaanResource extends Resource
{
    protected static ?string $model = Pemeriksaan::class;

    protected static ?string $navigationLabel ='Jadwal Pemeriksaan';
    protected static ?string $modelLabel ='Jadwal Pemeriksaan';

    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['pasien', 'dokter', 'sakit']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('no_rm')->label('Nomor rekam medis')->required(),
                DatePicker::make('tgl_pemeriksaan')->label('Tanggal Pemeriksaan')->required(),
                Select::make('no_pasien')
                    ->label('Nomor Pasien')
                    ->options(function () {
                        return \App\Models\Pasien::all()->mapWithKeys(function ($pasien) {
                            return [$pasien->no_pasien => "{$pasien->no_pasien} - {$pasien->nama_pasien}"];
                        });
                    })
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('kode_dokter')
                    ->label('Kode Dokter')
                    ->options(function () {
                        return \App\Models\Dokter::all()->mapWithKeys(function ($dokter) {
                            return [$dokter->kode_dokter => "{$dokter->kode_dokter} - {$dokter->nama_dokter}"];
                        });
                    })
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('kode_sakit')
                    ->label('Nama Penyakit')
                    ->options(function () {
                        return \App\Models\Sakit::all()->mapWithKeys(function ($sakit) {
                            return [$sakit->kode_sakit => "{$sakit->kode_sakit} - {$sakit->nama_sakit}"];
                        });
                    })
                    ->searchable()
                    ->preload()
                    ->required(),

                

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_rm')
                    ->label('No. RM')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_pemeriksaan')
                    ->label('Tanggal Pemeriksaan')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('pasien.nama_pasien')
                    ->label('Nama Pasien')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('dokter.nama_dokter')
                    ->label('Nama Dokter')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sakit.deskripsi_sakit')
                    ->label('Penyakit')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPemeriksaans::route('/'),
            'create' => Pages\CreatePemeriksaan::route('/create'),
            'edit' => Pages\EditPemeriksaan::route('/{record}/edit'),
        ];
    }
}
