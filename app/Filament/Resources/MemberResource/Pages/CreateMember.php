<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    protected function afterCreate(): void
    {
        // If an email is supplied, offer portal access automatically.
        if (! $this->record->email || $this->record->user_id) {
            return;
        }

        $existing = User::where('email', $this->record->email)->first();

        if ($existing) {
            $this->record->update(['user_id' => $existing->id]);

            Notification::make()
                ->title('Member linked to an existing portal account')
                ->body("{$this->record->email} already had a login, so it was linked to this member.")
                ->success()
                ->send();

            return;
        }

        $password = Str::password(10);

        $user = User::create([
            'name' => $this->record->full_name,
            'email' => $this->record->email,
            'password' => Hash::make($password),
            'role' => 'member',
            'phone' => $this->record->phone,
        ]);

        $this->record->update(['user_id' => $user->id]);

        Notification::make()
            ->title('Member created with portal access')
            ->body("A portal account was created for {$this->record->email}. Temporary password: {$password}")
            ->success()
            ->persistent()
            ->send();
    }
}
