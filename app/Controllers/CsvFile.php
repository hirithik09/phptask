<?php

namespace App\Controllers;

use App\Models\CsvModel;

class CsvFile extends BaseController
{
    // Upload CSV and save to DB (without saving file on server)
    public function uploadCSV()
    {
        $file = $this->request->getFile('csvfile');

        if ($file && $file->isValid()) {
            $model = new CsvModel();

            // Open the uploaded file directly (temporary file)
            if (($handle = fopen($file->getTempName(), "r")) !== FALSE) {
                $header = fgetcsv($handle); // skip header row if present

                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if (count($data) >= 3) { // avoid malformed rows
                        $model->insert([
                            'name' => trim($data[0]),
                            'email'     => trim($data[1]),
                            'status'    => trim($data[2])
                        ]);
                    }
                }

                fclose($handle);
            }

            return redirect()->to('/users')->with('message', 'CSV imported successfully!');
        }

        return 'Invalid file upload.';
    }

    // DataTables AJAX
    public function getUsers()
    {
        $request = service('request');
        $start   = $request->getGet('start');
        $length  = $request->getGet('length');
        $search  = $request->getGet('search')['value'] ?? '';

        $model = new CsvModel();

        $data = $model->getFilteredData($start, $length, $search);
        $recordsTotal = $model->getTotalCount();
        $recordsFiltered = $model->getFilteredCount($search);

        return $this->response->setJSON([
            'draw' => intval($request->getGet('draw')),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    // Render view
    public function index()
    {
        return view('users_list');
    }
}
