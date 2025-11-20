<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JabatanModel;
use App\Models\PegawaiModel;
use CodeIgniter\HTTP\ResponseInterface;

class JabatanController extends BaseController
{
    protected $modelJabatan;
    //session
    public function __construct() {
        // if (!session()->get('login')) {
        //     redirect()->to('/login')->with('error', 'Anda harus login terlebih dahulu.')->send();
        //     exit;
        // }
        $this->modelJabatan = new JabatanModel();
    }
    public function index()//menampilakn data 
    {
        $data['jabatan'] = $this->modelJabatan->findAll();
        return view('jabatan/index', $data);
    }
    public function show($id) //nemampilkan detail data
    {
        //
    }

    public function create() //menampilkan form menambahkan data
    {
        return view('jabatan/create');
    }

    public function store() //mnyimpan data
    {
        // rule validation
        $rules = [
            'nama_jabatan' => 'required',
            'deskripsi_jabatan' => 'required',
        ];

        $errors = [
            'nama_jabatan' => [
                'required' => 'Nama jabatan wajib diisi.',
            ],
            'deskripsi_jabatan' => [
                'required' => 'Deskripsi jabatan wajib diisi.',
            ],
        ];
        // tambah validasi
        $valData = $this->validate($rules, $errors);

        if (!$valData) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // menangkap inputan data dari form
        $data = [
            'nama_jabatan' => $this->request->getPost('nama_jabatan'),
            'deskripsi_jabatan' => $this->request->getPost('deskripsi_jabatan'),
        ];

        // Proses simpan data
        $this->modelJabatan->save($data);
        //buat flashdata
        session()->setFlashdata('success', 'Data jabatan berhasil ditambahkan.');
        
        return redirect()->to('/jabatan');
    }

    public function edit($id)
    {
        $data['jabatan'] = $this->modelJabatan->find($id);
        return view('jabatan/edit', $data);
    }

    public function update($id)
    {
        // tambah validasi
        $valData = $this->validate([
            'nama_jabatan' => 'required|min_length[3]|max_length[100]',
            'deskripsi_jabatan' => 'required|min_length[5]|max_length[255]',
        ]);

        if (!$valData) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id' => $id,
            'nama_jabatan' => $this->request->getPost('nama_jabatan'),
            'deskripsi_jabatan' => $this->request->getPost('deskripsi_jabatan'),
        ];

        $this->modelJabatan->save($data);
        //buat flashdata
        //session()->setFlashdata('success', 'Data jabatan berhasil diupdate.');
        return redirect()->to('/jabatan')->with('success', 'Data jabatan berhasil diupdate.');
    }

    public function delete($id)
    {
        //menampilkan notif data tidak bisa di hapus, karen terhubung ke tabel lain
        $modelPegawai = new PegawaiModel();
        $cekPegawai = $modelPegawai->where('jabatan_id', $id)->countAllResults();
        if($cekPegawai > 0) {
            return redirect()->to('jabatan')->with('invalid', 'Data jabatan tidak dapat dihapus karena digunakan di data pegawai. ');
        }

        // proses hapus
        $this->modelJabatan->delete($id);
        //buat flashdata
        session()->setFlashdata('success', 'Data jabatan berhasil dihapus.');
        return redirect()->to('/jabatan');
    }
}
