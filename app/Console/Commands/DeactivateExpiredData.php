<?php

namespace App\Console\Commands;

use App\Models\Message;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\ApprovalMitraIdentity;
use App\Models\VehicleDocument;
use App\Models\Transaction;

#[Signature('app:deactivate-expired-data')]
#[Description('Command description')]
class DeactivateExpiredData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        ApprovalMitraIdentity::where('status', 'Pending')
            ->whereNotExists(function ($query) {
                $query->selectRaw(1)
                    ->from('approval_vehicles')
                    ->whereColumn('approval_vehicles.owner_id', 'approval_mitra_identities.applicant_id');
            })
            ->where('created_at', '<=', now()->subHour())
            ->update(['status' => 'expired']);

        VehicleDocument::where('status', 'Valid')
            ->where('stnk_due_date', '<', now()->addDays(5))
            ->update(['status' => 'Due']);

        VehicleDocument::where('status', 'Due')
            ->where('stnk_due_date', '<', now()->subDay())
            ->update(['status' => 'Expired']);

        $transactionCheck = Transaction::where('status', 'Upcoming')
            ->where('start_date', '<=', now()->addHour())
            ->get();

        foreach ($transactionCheck as $transaction) {
            Message::message(
                $transaction->customer_id,
                'Silahkan datang segera ke lokasi pengambilan ' 
                . $transaction->location->name 
                . ' yang berada di alamat '
                . $transaction->location->address . 
                '. Kendaraan anda akan siap dalam 1 jam dari sekarang. Maksimal batas waktu pengambilan adalah 35 menit dari waktu yang seharusnya',
                'Announcement',
                'Segera Ambil Kendaraanmu'
            );
            $transaction->status = 'Awaiting Pickup';
            $transaction->save();   
        }

        $transactionCreateCheck = Transaction::where('status', 'Pending')
            ->where('created_at', '<', now()->subMinutes(30))
            ->get();

        foreach ($transactionCreateCheck as $transaction) {
            Message::message(
                $transaction->customer_id,
                '. Pesanan anda tidak valid lagi, Mitra tidak menerima permintaan sewa anda',
                'Announcement',
                'Pesanan Lewat Waktu'
            );
            $transaction->status = 'Expired';
            $transaction->save();
        }

        $transactionAdminApprove = Transaction::where('status', 'Waiting')
            ->where('created_at', '<', now()->subHours(2))
            ->get();

        foreach ($transactionAdminApprove as $transaction) {
            Message::message(
                $transaction->customer_id,
                '. Pesanan anda tidak ditaggapi admin, untuk kenyamanan bersama kami memutuskan membatalkan transaksi ini',
                'Announcement',
                'Pesanan Lewat Waktu'
            );
            $transaction->status = 'Expired';
            $transaction->save();
        }

        $transactionNotComing =  Transaction::where('status', 'Awaiting Pickup')
            ->where('start_date', '<', now()->subMinutes(40))
            ->get();

        foreach ($transactionNotComing as $transaction){
            $transaction->status = "Not Coming";
            $transaction->save();

            // Message::message(
            //     $transaction->customer_id,
            //     'Anda terlambat mengambil kendaraan '. $transaction->vehicle->brand . ' '. $transaction->vehicle->model .' yang sebelumnya telah anda pesan.'
            //     .' kami memutuskan untuk membatalkan transaksi tersebut,'
            //     .' Anda dapat mengajukan refund dengan mengirim bukti berupa screenshoot data transaksi yang dibatalkan tersebut' ,
            //     'Announcement',
            //     'Transaksi Dibatalkan'
            // );
        }

        $transactionReturn = Transaction::where('status', 'In Progress')
            ->where('end_date', '<',now()->addHour())
            ->get();

        foreach ($transactionReturn as $transaction){
            $transaction->status = 'Awaiting Return';
            $transaction->save();
            Message::message(
                $transaction->customer_id,
                'Anda sudah boleh mengembalikan kendaraan ' 
                . $transaction->vehicle->brand . ' ' . $transaction->vehicle->model 
                . ' ke alamat '
                . $transaction->location->address . 
                '. Dalam 1 jam dari sekarang, kendaraan anda akan melewati batas waktu pengembalian',
                'Announcement',
                'Segera Kembalikan Kendaraanmu'
            );
        }

        $transactionLateBuy = Transaction::where('status', 'Unpaid')
            ->where('created_at', '<',now()->subHours(4))
            ->get();

        foreach ($transactionLateBuy as $transaction){
            $transaction->status = 'Expired';
            $transaction->save();
            Message::message(
                $transaction->customer_id,
                'Anda terlambat membayar transaksi dengan kendaraan ' 
                . $transaction->vehicle->brand . ' ' . $transaction->vehicle->model 
                . ' yang pengambilannya beralamat di '
                . $transaction->location->address . 
                '. Kami memutuskan untuk membatalkan transaksi tersebut.',
                'Announcement',
                'Segera Kembalikan Kendaraanmu'
            );
        }

        $transactionNotReturn = Transaction::where('status', 'Awaiting Return')
            ->where('end_date', '<', now()->subMinutes(40))
            ->get();
        
            foreach ($transactionNotReturn as $transaction){
                $transaction->violator_id = $transaction->customer_id;
                $transaction->status = "Not Return";
                $transaction->save();
            }
    }
}
