<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;
use CodeIgniter\HTTP\ResponseInterface;

class PegawaiController extends BaseController
{
    protected $modelPegawai;

    public function __construct() {
        $this->modelPegawai = new PegawaiModel();
    }
    public function index()//menampilakn data 
    {
        // jumlah data perhalaman
        $perPage = 10;
        // halaman saat ini
        $page = $this->request->getVar('page') ?? 1;

        // ambil data pegawai kalau tidak ada relasi/ menampilkan data dari tabel lain
        //$data = ['pegawai' => $this->modelPegawai->paginate($perPage, 'default', $page)];

        // ambil data pegawai dengan relasi/join ke tabel jabatan
        $data['pegawai'] = $this->modelPegawai->getPegawaiWithJabatan($perPage, $page);
        $data['pager'] = $this->modelPegawai->pager;

        return view('pegawai/index', $data);
    }
    public function show($id) //nemampilkan detail data
    {
        $data['pegawai'] = $this->modelPegawai->getPegawaiWithJabatanWhere($id);
        return view('pegawai/show', $data);
    }

    public function create() //menampilkan form menambahkan data
    {
        $jabatanModel = new \App\Models\JabatanModel();
        $data['jabatan'] = $jabatanModel->findAll();
        return view('pegawai/create', $data);
    }

    public function store() //mnyimpan data
    {

        //rule validation
        $rules = [
            'nama_pegawai' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'jabatan_id' => 'required|numeric',
            'file_foto' => 'uploaded[file_foto]|max_size[file_foto,2048]|is_image[file_foto]|mime_in[file_foto,image/jpg,image/jpeg,image/png,image/gif]'
        ];

        $errors = [
            'nama_pegawai' => [
                'required' => 'Nama pegawai wajib diisi.',
            ],
            'alamat' => [
                'required' => 'Alamat wajib diisi.',
            ],
            'telepon' => [
                'required' => 'Telepon wajib diisi.',
            ],
            'jabatan_id' => [
                'required' => 'Jabatan wajib dipilih.',
                'numeric' => 'Jabatan harus berupa angka.',
            ],
            'file_foto' => [
                'uploaded' => 'Foto wajib diunggah.',
                'max_size' => 'Ukuran foto maksimal 2MB.',
                'is_image' => 'File yang diunggah harus berupa gambar.',
                'mime_in' => 'Format gambar harus jpg, jpeg, png, atau gif.',
            ],
        ];

        // tambah validasi
        $valData = $this->validate($rules, $errors);
        if (!$valData) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // menangkap inputan data dari form
        $data = [
            'nama_pegawai' => $this->request->getPost('nama_pegawai'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
            'jabatan_id' => $this->request->getPost('jabatan_id'),
        ];

        //menghandle foto
        $fileFoto = $this->request->getFile('file_foto');
        if($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namafile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namafile);
            $data['foto_pegawai'] = $namafile;
        }

        // Proses simpan data
        $this->modelPegawai->save($data);
        //buat flashdata swal
        session()->setFlashdata( [
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data pegawai berhasil ditambahkan.'
        ]); 
        return redirect()->to('pegawai');
    }

    public function edit($id)
    {
        $data['pegawai'] = $this->modelPegawai->find($id);
        $modelJabatan = new \App\Models\JabatanModel();
        $data['jabatan'] = $modelJabatan->findAll();
        return view('pegawai/edit', $data);
    }

    public function update($id)
    {
        // tambah validasi  
        $rules = [
            'nama_pegawai' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'jabatan_id' => 'required|numeric',
            'file_foto' => 'max_size[file_foto,2048]|is_image[file_foto]|mime_in[file_foto,image/jpg,image/jpeg,image/png,image/gif]'
        ];

        $errors = [
            'nama_pegawai' => [
                'required' => 'Nama pegawai wajib diisi.',
            ],
            'alamat' => [
                'required' => 'Alamat wajib diisi.',
            ],
            'telepon' => [
                'required' => 'Telepon wajib diisi.',
            ],
            'jabatan_id' => [
                'required' => 'Jabatan wajib dipilih.',
                'numeric' => 'Jabatan harus berupa angka.',
            ],
            'file_foto' => [
                'max_size' => 'Ukuran foto maksimal 2MB.',
                'is_image' => 'File yang diunggah harus berupa gambar.',
                'mime_in' => 'Format gambar harus jpg, jpeg, png, atau gif.',
            ],
        ];

        $valData = $this->validate($rules, $errors);
        if (!$valData) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'id' => $id,
            'nama_pegawai' => $this->request->getPost('nama_pegawai'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
            'jabatan_id' => $this->request->getPost('jabatan_id'),
        ];

        //menghandle foto
        $fileFoto = $this->request->getFile('file_foto');
        if($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namafile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namafile);
            $data['foto_pegawai'] = $namafile;


            //menghapus foto lama
            $fotoLama = $this->request->getPost('foto_lama');
            if (!empty($fotoLama)) {
                $filePath = 'uploads/' . $fotoLama;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->modelPegawai->save($data);
        //buat flashdata swal
        session()->setFlashdata( [
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data pegawai berhasil diupdate.'
        ]); 
        return redirect()->to('/pegawai');
    }

    public function delete($id)
    {
        $pegawai = $this->modelPegawai->find($id);
        if ($pegawai) {
            if (!empty($pegawai->foto_pegawai)) {
                $filePath = 'uploads/' . $pegawai->foto_pegawai;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
            $this->modelPegawai->delete($id);
        }
        //buat flashdata swal
        session()->setFlashdata( [
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data pegawai berhasil dihapus.'
        ]); 
        return redirect()->to('/pegawai');
    }
}