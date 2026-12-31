<?php

namespace App\Domains\Helpdesk\Controllers;

use App\Domains\Helpdesk\Models\HelpdeskModel;

use App\Shared\BaseController;
use App\Domains\Assistance\Services\AssistanceExportService;
use App\Domains\Assistance\Controllers\AssistanceController;

class HelpdeskPublicController extends BaseController
{
    protected $helpdeskModel;
    protected $assistanceExportService;

    public function __construct()
    {
        $this->helpdeskModel = new HelpdeskModel();
        $this->assistanceExportService = new AssistanceExportService();
    }

    public function index()
    {
        $data = [
            'title' => 'Helpdesk',
            'agencies' => $this->assistanceExportService->getAgencyOptions(),
            'categoryMap' => AssistanceController::CATEGORY_MAP,
            'servicesMap' => AssistanceController::SERVICES_MAP,
            'keteranganByServiceMap' => AssistanceController::KETERANGAN_BY_SERVICE_MAP,
            'isPublic' => true
        ];

        return view('helpdesk/public_form', $data);
    }

    public function submit()
    {
        $rules = [
            'nama_pemohon' => 'required',
            'nip_pemohon' => 'required',
            'kontak_whatsapp' => 'required',
            'agency_info' => 'required',
            'category' => 'required',
            'service' => 'required',
            'kategori_layanan' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $agencyInfo = $this->request->getPost('agency_info');
        $agencyParts = explode('|', $agencyInfo);
        
        $agencyType = $agencyParts[0] ?? null;
        $agencyId = $agencyParts[1] ?? null;
        $agencyName = $agencyParts[2] ?? '';

        $tiketId = $this->helpdeskModel->generateTiketId();

        $data = [
            'tiket_id' => $tiketId,
            'nama_pemohon' => $this->request->getPost('nama_pemohon'),
            'nip_pemohon' => $this->request->getPost('nip_pemohon'),
            'kontak_whatsapp' => $this->request->getPost('kontak_whatsapp'),
            'agency_id' => $agencyId,
            'agency_type' => $agencyType,
            'agency_name' => $agencyName,
            'category' => $this->request->getPost('category'),
            'service' => $this->request->getPost('service'),
            'kategori_layanan' => $this->request->getPost('kategori_layanan'),
            'status' => 'Menunggu'
        ];

        $insertId = $this->helpdeskModel->insert($data);

        // Kirim notifikasi Telegram agar tiket publik segera ditindaklanjuti
        try {
            $esc = static fn ($val) => htmlspecialchars((string) $val, ENT_NOQUOTES, 'UTF-8');
            $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
            $builder->setTitle('TIKET HELPDESK BARU', '🎫')
                    ->addKeyValue('No. Tiket', $esc($tiketId), '🆔')
                    ->addKeyValue('Pemohon', $esc($data['nama_pemohon']), '👤')
                    ->addKeyValue('NIP', $esc($data['nip_pemohon']), '🪪')
                    ->addKeyValue('WhatsApp', $esc($data['kontak_whatsapp']), '📱')
                    ->addKeyValue('Instansi', $esc($data['agency_name']), '🏛️')
                    ->addKeyValue('Kategori', $esc($data['category']), '📂')
                    ->addKeyValue('Layanan', $esc($data['service']), '🛠️')
                    ->addKeyValue('Keperluan', $esc($data['kategori_layanan']), '📝');

            if ($insertId) {
                $detailUrl = htmlspecialchars(site_url('helpdesk/manage/detail/' . $insertId), ENT_QUOTES, 'UTF-8');
                $builder->addText("🔗 <a href=\"{$detailUrl}\">Buka Tiket</a>");
            }

            $telegram = new \App\Shared\Libraries\TelegramLibrary();
            $telegram->sendMessage($builder->build());
        } catch (\Throwable $te) {
            log_message('error', 'Failed to send Telegram notification for new helpdesk ticket: ' . $te->getMessage());
        }

        return redirect()->to('helpdesk/success/' . $tiketId);
    }

    public function success($tiketId)
    {
        $ticket = $this->helpdeskModel->where('tiket_id', $tiketId)->first();
        if (!$ticket) {
            return redirect()->to('helpdesk');
        }

        $data = [
            'title' => 'Helpdesk',
            'ticket' => $ticket,
            'isPublic' => true
        ];

        return view('helpdesk/public_success', $data);
    }
}
