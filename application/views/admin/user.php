<style>
  .table td {
    font-size: 12px;
    vertical-align: middle;
  }

  .table thead th {
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    position: sticky;
    top: 0;
    z-index: 2;
    background: #fff;
    border-bottom: 2px solid #dee2e6;
  }

  .table tbody tr:hover {
    background-color: #f8fafc;
  }

  .table-responsive {
    max-height: calc(100vh - 260px);
    overflow-y: auto;
    border-radius: 8px;
  }

  .custom-card {
    border-radius: 12px;
    border: none;
    overflow: hidden;
  }

  .custom-header {
    background: #f1f1f1;
    padding: 14px 18px;
    box-shadow: inset 0 -1px 0 #e0e0e0;
  }

  .icon-box {
    width: 36px;
    height: 36px;
    background: #e7f1ff;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .custom-header h5 {
    font-weight: 600;
    color: #2c7be5;
  }

  .custom-header small {
    color: #888;
    font-size: 12px;
  }

  .action-group {
    display: flex;
    justify-content: center;
    gap: 4px;
  }

  .btn-action {
    padding: 4px 10px;
    border-radius: 6px;
  }

  .badge {
    font-size: 11px;
    padding: 5px 8px;
    border-radius: 6px;
  }

  .modal-content {
    border-radius: 12px;
    border: none;
  }

  .modal-header {
    border-bottom: none;
  }

  .modal-footer {
    border-top: none;
  }

  .role-admin {
    padding: 6px;
    border-radius: 6px;
    background-color: #FEE2E2;
    color: #991B1B;
  }

  .role-sales {
    padding: 6px;
    border-radius: 6px;
    background-color: #DBEAFE;
    color: #1E40AF;
  }

  .role-accounting {
    padding: 6px;
    border-radius: 6px;
    background-color: #DCFCE7;
    color: #166534;
  }
</style>
<div class="card shadow-sm custom-card">

  <div class="card-header custom-header d-flex justify-content-between align-items-center">

    <div class="d-flex align-items-center">
      <div class="icon-box mr-3 d-flex align-items-center justify-content-center">
        <i class="fas fa-user text-primary"></i>
      </div>
      <div>
        <h5 class="mb-0">Manajemen User</h5>
        <small>Pengaturan akun pengguna sistem</small>
      </div>
    </div>

    <button type="button"
      class="btn btn-success btn-sm"
      data-toggle="modal"
      data-target="#modal_tambah">
      <i class="fas fa-plus"></i> Tambah
    </button>

  </div>
  <div class="card-body">

  <div class="d-flex justify-content-between mb-3">
    <div id="dt-buttons"></div>
    <div id="dt-search"></div>
  </div>

  <div class="table-responsive">
    <table class="table table-striped" id="datatable" style="width: 100%;">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>Username</th>
          <th class="text-center">Role</th>
          <th class="text-center">Menu</th>
        </tr>
      </thead>

      <tbody>
        <?php $no = 1;
        foreach ($user as $k) { ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $k->nama ?></td>
            <td><?= $k->username ?></td>
            <td class="text-center">
              <?php
              if ($k->id_role == 1) {
                echo "<span class='role-admin'>Administrator</span>";
              } else if ($k->id_role == 2) {
                echo "<span class='role-sales'>Sales</span>";
              } else if ($k->id_role == 3) {
                echo "<span class='role-accounting'>Akunting</span>";
              } else {
                echo "<span class='badge badge-secondary'>Tidak ada</span>";
              }
              ?>
            </td>
            <td class="text-center">
              <div class="action-group">
                <button type="button"
                  class="btn btn-warning btn-sm btn-action"
                  data-toggle="modal"
                  data-target="#exampleModalCenter"
                  data-id="<?= $k->id ?>">
                  <i class="fas fa-edit"></i>
                </button>

                <button type="button"
                  class="btn btn-info btn-sm btn-action"
                  data-toggle="modal"
                  data-target="#modal_reset"
                  data-id="<?= $k->id ?>">
                  <i class="fas fa-key"></i>
                </button>

                <button
                  class="btn btn-danger btn-sm btn-action btn_delete"
                  data-id="<?= $k->id ?>">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
          </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modal_tambah" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
  <form action="<?= base_url('User/simpan') ?>" method="POST">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="exampleModalLongTitle">Tambah User Baru</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="form-group">
            <label for="">Nama Lengkap:</label>
            <input type="text" name="NamaLengkap" class="form-control form-control-sm" required>
          </div>
          <div class="form-group">
            <label for="">Username :</label>
            <input type="text" name="username" id="username_add" class="form-control form-control-sm" maxlength="50" required>
            <div class="invalid-feedback"></div>
            <small class="text-danger">( Untuk admin Harus sama dg pengguna di easy accounting )</small>
          </div>
          <div class="form-group">
            <label for="">Password :</label>
            <input type="password" name="password" class="form-control form-control-sm" required>
          </div>
          <div class="form-group">
            <label for="">Role :</label>
            <select name="role" class="form-control form-control-sm" required>
              <option value="">- Pilih Role -</option>
              <option value="1">Administrator</option>
              <option value="2">Sales</option>
              <option value="3">Akunting</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success btn-sm">Simpan</button>
        </div>
      </div>
    </div>
  </form>
</div>
<!-- end tambah -->

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
  <form action="<?= base_url('User/update') ?>" method="POST">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header bg-warning text-white">
          <h5 class="modal-title" id="exampleModalLongTitle">Update Data User</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Nama Lengkap:</label>
            <input type="text" name="nama_update" id="NamaLengkap" class="form-control form-control-sm" required>
            <input type="hidden" name="id_user" id="id_user_update" class="form-control form-control-sm">
          </div>
          <div class="form-group">
            <label for="">Username :</label>
            <input type="text" name="username" id="username" class="form-control form-control-sm" maxlength="50" required>
            <div class="invalid-feedback"></div>
            <small class="text-danger">( Untuk admin Harus sama dg pengguna di easy accounting )</small>
          </div>
          <div class="form-group">
            <label for="">Role :</label>
            <select name="role" id="role" class="form-control form-control-sm" required>
              <option value="">- Pilih Role -</option>
              <option value="1">Administrator</option>
              <option value="2">Sales</option>
              <option value="3">Akunting</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
        </div>
      </div>
    </div>
  </form>
</div>
<!-- Modal -->
<div class="modal fade" id="modal_reset" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
  <form action="<?= base_url('User/reset') ?>" method="POST">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title" id="exampleModalLongTitle">Reset Password User</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Nama Lengkap:</label>
            <input type="text" id="NamaLengkap_r" class="form-control form-control-sm" readonly>
            <input type="hidden" name="id_user" id="id_user_r" class="form-control form-control-sm">
          </div>
          <div class="form-group">
            <label for="">Username :</label>
            <input type="text" name="username" id="username_r" class="form-control form-control-sm" readonly>
          </div>
          <hr>
          Noted : Password user akan menjadi default = "password"

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-sm">Reset</button>
        </div>
      </div>
    </div>
  </form>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    $('#exampleModalCenter, #modal_reset').on('show.bs.modal', function(event) {
      const form = this.querySelector('form');
      const id = $(event.relatedTarget).data('id');
      const fields = $(form).find('input, select, button[type="submit"]');
      form.reset();
      fields.prop('disabled', true);

      const request = $.getJSON('<?= base_url('User/getdata') ?>', { id_user: id })
        .done(function(user) {
          form.elements.id_user.value = user.id;
          form.elements.username.value = user.username;
          if (form.elements.role) {
            form.elements.nama_update.value = user.nama;
            form.elements.role.value = user.id_role;
          } else {
            $('#NamaLengkap_r').val(user.nama);
          }
          fields.prop('disabled', false);
        })
        .fail(function(xhr, status) {
          if (status !== 'abort') {
            Swal.fire('Gagal memuat data user', 'Tutup form dan coba lagi.', 'error');
          }
        });
      $(this).one('hide.bs.modal', function() {
        request.abort();
      });
    });

    function validasiUsername(input, idUser) {
      const form = input.form;
      const modal = $(form).closest('.modal');
      const feedback = $(input).next('.invalid-feedback');
      let request = null;
      let simpan = false;

      function resetValidasi() {
        if (request) request.abort();
        simpan = false;
        input.setCustomValidity('');
        $(input).removeClass('is-invalid');
        feedback.text('');
      }

      function tandaiInvalid(pesan) {
        input.setCustomValidity(pesan);
        $(input).addClass('is-invalid');
        feedback.text(pesan);
      }

      function periksa() {
        if (request || input.validity.customError || !modal.hasClass('show')) return;
        const username = input.value.trim();
        if (!username) {
          tandaiInvalid('Username wajib diisi.');
          return;
        }

        const data = { kode: username };
        if (idUser) data.id_user = idUser.value;
        request = $.post('<?= base_url('User/cek_username') ?>', data, null, 'json')
          .done(function(response) {
            if (response.exist) {
              tandaiInvalid('Username sudah digunakan.');
              Swal.fire('Username sudah ada', 'Silakan pilih username lain.', 'warning');
            } else if (simpan && form.reportValidity()) {
              form.submit();
            }
          })
          .fail(function(xhr, status) {
            if (status !== 'abort') {
              Swal.fire('Gagal memeriksa username', 'Silakan coba lagi.', 'error');
            }
          })
          .always(function() {
            request = null;
            simpan = false;
          });
      }

      $(input).on('input', resetValidasi).on('blur', periksa);
      modal.on('hide.bs.modal', resetValidasi);
      $(form).on('submit', function(event) {
        event.preventDefault();
        // Klik Simpan juga memicu blur. Tunggu hasil pemeriksaan yang sedang berjalan.
        simpan = true;
        periksa();
      });
    }

    validasiUsername(document.getElementById('username_add'));
    validasiUsername(document.getElementById('username'), document.getElementById('id_user_update'));
  });
</script>

<script>
  $('.btn_delete').click(function(e) {
    const id = $(this).data('id');
    e.preventDefault();
    Swal.fire({
      title: 'Hapus Data',
      text: "Apakah anda yakin untuk Menghapusnya ?",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      cancelButtonText: 'Batal',
      confirmButtonText: 'Yakin'
    }).then((result) => {
      if (result.isConfirmed) {
        location.href = "<?php echo base_url('User/hapus_data/') ?>" + id;
      }
    })
  })
</script>
