<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Reset onboarding timestamps when forcing a password change or setting a new password with that flag enabled.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $mustChangePassword = (bool) ($data['must_change_password'] ?? false);
        $wasMustChangePassword = (bool) $this->record->must_change_password;
        $passwordChanged = filled($data['password'] ?? null);

        if ($mustChangePassword && (! $wasMustChangePassword || $passwordChanged)) {
            $data['first_login_at'] = null;
            $data['password_changed_at'] = null;
        }

        return $data;
    }
}
