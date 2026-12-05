<?php

namespace App\Notifications;

use App\Models\ClientAccount;
use App\Models\Pekerja;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WorkerSelected extends Notification
{
    use Queueable;

    protected ClientAccount $clientAccount;
    protected Pekerja $pekerja;

    public function __construct(ClientAccount $clientAccount, Pekerja $pekerja)
    {
        $this->clientAccount = $clientAccount;
        $this->pekerja = $pekerja;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $username = $this->clientAccount->user?->username ?? ('client#' . $this->clientAccount->id);
        return [
            'client_account_id' => $this->clientAccount->id,
            'username' => $username,
            'pekerja_id' => $this->pekerja->id,
            'pekerja_nama' => $this->pekerja->nama,
            'message' => "Client {$username} memilih calon pekerja {$this->pekerja->nama}",
        ];
    }
}
