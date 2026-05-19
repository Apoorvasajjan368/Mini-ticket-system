<?php

namespace App\Controllers;

use App\Models\TicketModel;

class Ticket extends BaseController
{
    public function index()
    {
        $model = new TicketModel();

        $data['tickets'] = $model->orderBy('id', 'DESC')->findAll();

        return view('ticket_page', $data);
    }

    public function store()
    {
        $model = new TicketModel();

        $model->save([
            'customer_name' => $this->request->getPost('customer_name'),
            'mobile' => $this->request->getPost('mobile'),
            'issue_title' => $this->request->getPost('issue_title'),
            'description' => $this->request->getPost('description'),
            'priority' => $this->request->getPost('priority'),
            'status' => 'Pending'
        ]);

        return redirect()->to('/');
    }

    public function updateStatus($id)
    {
        $model = new TicketModel();

        $model->update($id, [
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/');
    }
}