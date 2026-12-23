<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('login') == false) {
			redirect(base_url('auth'));
		}

		// Tangani kegagalan query di sini agar respons tetap berupa JSON atau alert.
		$this->db->db_debug = false;
	}

	public function index()
	{
		$data['view'] = 'admin/user';
		$data['title'] = 'Data User';
		$query = $this->db->select('id, nama, username, id_role')->order_by('id', 'DESC')
			->get_where('tb_user', ['status' => 1]);
		if (!$query) {
			show_error('Data user gagal dimuat.', 500);
		}
		$data['user'] = $query->result();
		$this->load->view('templates/header.php', $data);
		$this->load->view('templates/index.php', $data);
		$this->load->view('templates/footer.php');
	}

	public function getdata()
	{
		$id_user = $this->idUser($this->input->get('id_user'));
		$query = $this->db->select('id, nama, username, id_role')
			->get_where('tb_user', ['id' => $id_user, 'status' => 1], 1);
		$user = $query ? $query->row() : null;
		return $this->output->set_content_type('application/json')
			->set_status_header($user ? 200 : ($query ? 404 : 500))
			->set_output(json_encode($user));
	}

	public function simpan()
	{
		$data = array(
			'nama' => $this->input->post('NamaLengkap'),
			'username' => $this->usernameForm(),
			'password' => md5($this->input->post('password')),
			'id_role' => $this->input->post('role')
		);
		if (!$this->db->insert('tb_user', $data)) {
			return $this->gagal('Data user gagal ditambahkan.');
		}
		tampil_alert('success', 'BERHASIL', 'Data user berhasil ditambahkan.');
		redirect('User');
	}

	public function update()
	{
		$id_user = $this->idUser($this->input->post('id_user'));
		if (!$id_user) {
			return $this->gagal('ID user tidak valid.');
		}
		$data = array(
			'nama' => $this->input->post('nama_update'),
			'username' => $this->usernameForm($id_user),
			'id_role' => $this->input->post('role')
		);
		$this->ubahUserAktif($id_user, $data, 'Data user berhasil diperbarui.');
	}

	public function reset()
	{
		$id_user = $this->idUser($this->input->post('id_user'));
		$this->ubahUserAktif($id_user, ['password' => md5('password')], 'Password user berhasil direset.');
	}

	public function hapus_data($id)
	{
		$this->ubahUserAktif($this->idUser($id), ['status' => 0], 'Data user berhasil dihapus.');
	}

	public function cek_username()
	{
		$kode = $this->input->post('kode');
		$id_user = $this->idUser($this->input->post('id_user'));
		$exist = $this->usernameTerpakai(is_string($kode) ? trim($kode) : '', $id_user);
		return $this->output->set_content_type('application/json')
			->set_status_header($exist === null ? 500 : 200)
			->set_output(json_encode(['exist' => $exist]));
	}

	private function idUser($id)
	{
		return filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
	}

	private function usernameTerpakai($username, $id_user = null)
	{
		$where = ['username' => $username, 'status' => 1];
		if ($id_user) {
			$where['id !='] = $id_user;
		}
		$query = $this->db->select('id')->get_where('tb_user', $where, 1);
		return $query ? $query->num_rows() > 0 : null;
	}

	private function usernameForm($id_user = null)
	{
		$input = $this->input->post('username');
		$username = is_string($input) ? trim($input) : '';
		if ($username === '' || mb_strlen($username) > 50) {
			return $this->gagal('Username wajib diisi dan maksimal 50 karakter.');
		}
		$terpakai = $this->usernameTerpakai($username, $id_user);
		if ($terpakai === null) {
			return $this->gagal('Username gagal diperiksa. Silakan coba lagi.');
		}
		if ($terpakai) {
			return $this->gagal('Username sudah digunakan. Silakan pilih username lain.');
		}
		return $username;
	}

	private function ubahUserAktif($id_user, $data, $pesan)
	{
		if (!$id_user) {
			return $this->gagal('ID user tidak valid.');
		}
		$where = ['id' => $id_user, 'status' => 1];
		if (!$this->db->update('tb_user', $data, $where)) {
			return $this->gagal('Perubahan gagal disimpan. Silakan coba lagi.');
		}
		if ($this->db->affected_rows() === 0) {
			$query = $this->db->select('id')->get_where('tb_user', $where, 1);
			if (!$query || !$query->num_rows()) {
				return $this->gagal('Data user tidak ditemukan atau sudah tidak aktif.');
			}
			tampil_alert('info', 'Tidak ada perubahan', 'Data user masih sama.');
		} else {
			tampil_alert('success', 'BERHASIL', $pesan);
		}
		redirect('User');
	}

	private function gagal($pesan)
	{
		tampil_alert('error', 'GAGAL', $pesan);
		redirect('User');
	}
}
