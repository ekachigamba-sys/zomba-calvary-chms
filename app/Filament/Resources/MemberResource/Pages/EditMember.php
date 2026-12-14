<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use App\Models\User;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('portalAccount')
                ->label(fn () => $this->record->user_id ? 'Reset portal password' : 'Create portal account')
                ->icon('heroicon-o-key')
                ->requiresConfirmation()
                ->action(function () {
                    if (! $this->record->email) {
                        Notification::make()->title('Add an email address first')->danger()->send();

                        return;
                    }

                    $password = Str::password(10);

                    if ($this->record->user_id) {
                        $this->record->user->update(['password' => Hash::make($password)]);
                    } else {
                        $user = User::create([
                            'name' => $this->record->full_name,
                            'email' => $this->record->email,
                            'password' => Hash::make($password),
                            'role' => 'member',
                            'phone' => $this->record->phone,
                        ]);
                        $this->record->update(['user_id' => $user->id]);
                    }

                    Notification::make()
                        ->title('Portal password set')
                        ->body("Temporary password for {$this->record->email}: {$password}")
                        ->success()
                        ->persistent()
                        ->send();
                }),
            Actions\Action::make('statement')
                ->label('Giving statement')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn () => route('admin.statements.download', [$this->record, now()->year]))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }
}
