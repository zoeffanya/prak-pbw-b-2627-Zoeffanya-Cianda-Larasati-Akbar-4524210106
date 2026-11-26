<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MahasiswaController extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    /**
     * Aturan validasi data mahasiswa.
     */
    private function validationRules($id = null)
    {
        $nimRule = 'required|min_length[5]|max_length[20]';

        if ($id === null) {
            $nimRule .= '|is_unique[mahasiswa.nim]';
        } else {
            $nimRule .= '|is_unique[mahasiswa.nim,id,' . $id . ']';
        }

        return [
            'nim' => [
                'rules' => $nimRule,
                'errors' => [
                    'required'   => 'NIM wajib diisi.',
                    'min_length' => 'NIM minimal 5 karakter.',
                    'max_length' => 'NIM maksimal 20 karakter.',
                    'is_unique'  => 'NIM sudah terdaftar.',
                ],
            ],

            'nama' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                    'max_length' => 'Nama maksimal 100 karakter.',
                ],
            ],

            'prodi' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required'   => 'Program studi wajib diisi.',
                    'max_length' => 'Program studi maksimal 100 karakter.',
                ],
            ],

            'ipk' => [
                'rules' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[4]',
                'errors' => [
                    'required'               => 'IPK wajib diisi.',
                    'numeric'                => 'IPK harus berupa angka.',
                    'greater_than_equal_to'  => 'IPK minimal 0.',
                    'less_than_equal_to'     => 'IPK maksimal 4.',
                ],
            ],
        ];
    }

    /**
     * Menampilkan daftar mahasiswa.
     */
    public function index()
    {
        $data = [
            'mahasiswa' => $this->mahasiswaModel
                ->orderBy('id', 'DESC')
                ->findAll(),
        ];

        return view('mahasiswa/index', $data);
    }

    /**
     * Menampilkan formulir tambah mahasiswa.
     */
    public function create()
    {
        return view('mahasiswa/create', [
            'input' => [],
        ]);
    }

    /**
     * Menyimpan data mahasiswa baru.
     */
    public function store()
    {
        $data = [
            'nim'   => trim((string) $this->request->getPost('nim')),
            'nama'  => trim((string) $this->request->getPost('nama')),
            'prodi' => trim((string) $this->request->getPost('prodi')),
            'ipk'   => $this->request->getPost('ipk'),
        ];

        if (!$this->validate($this->validationRules())) {
            return view('mahasiswa/create', [
                'validation' => $this->validator,
                'input'      => $data,
            ]);
        }

        $this->mahasiswaModel->insert($data);

        return redirect()
            ->to(site_url('mahasiswa'))
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit mahasiswa.
     */
    public function edit($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            throw PageNotFoundException::forPageNotFound(
                'Data mahasiswa tidak ditemukan.'
            );
        }

        return view('mahasiswa/edit', [
            'mahasiswa' => $mahasiswa,
            'input'     => $mahasiswa,
        ]);
    }

    /**
     * Memperbarui data mahasiswa.
     */
    public function update($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            throw PageNotFoundException::forPageNotFound(
                'Data mahasiswa tidak ditemukan.'
            );
        }

        $data = [
            'nim'   => trim((string) $this->request->getPost('nim')),
            'nama'  => trim((string) $this->request->getPost('nama')),
            'prodi' => trim((string) $this->request->getPost('prodi')),
            'ipk'   => $this->request->getPost('ipk'),
        ];

        if (!$this->validate($this->validationRules($id))) {
            return view('mahasiswa/edit', [
                'mahasiswa'  => $mahasiswa,
                'validation' => $this->validator,
                'input'      => $data,
            ]);
        }

        $this->mahasiswaModel->update($id, $data);

        return redirect()
            ->to(site_url('mahasiswa'))
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Menghapus data mahasiswa.
     */
    public function delete($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            throw PageNotFoundException::forPageNotFound(
                'Data mahasiswa tidak ditemukan.'
            );
        }

        $this->mahasiswaModel->delete($id);

        return redirect()
            ->to(site_url('mahasiswa'))
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}