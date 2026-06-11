<?php
namespace App\Traits;

use App\Mail\BuildMailable;
use Illuminate\Support\Facades\Mail;
use App\Notifications\DatabaseBroadcast;

trait MeSender
{
    public function fireMail($to, $view, $subject, $model)
    {
        $data = [
            'view' => $view,
            'subject' => $subject,
            'model' => $model
        ];
        
        Mail::to($to)->send(new BuildMailable($data));

        return count(Mail::failures()) > 0;
    }
}
?>
