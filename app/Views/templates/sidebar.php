 <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

     <!-- Sidebar - Brand -->
     <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url(in_groups('admin') ? 'admin' : 'user'); ?>">
         <div class="sidebar-brand-icon rotate-n-15">
             <img src="<?= base_url('img/rabbit-mark.svg'); ?>" alt="">
         </div>
         <div class="sidebar-brand-text mx-3">Diagnosis Kelinci</div>
     </a>


     <!-- Divider -->
     <hr class="sidebar-divider">


     <?php if (in_groups('admin')) : ?>

         <!-- Menu Admin -->

         <!-- Nav Item - Dashboard Admin-->
         <li class="nav-item <?= ($title == 'Dashboard') ? 'active' : ''; ?>">
             <a class="nav-link" href="<?= base_url('admin/'); ?>">
                 <i class="fas fa-tachometer-alt"></i>
                 <span>Dashboard</span></a>
         </li>

         <!-- Nav Item - User List -->
         <li class="nav-item <?= ($title == 'Daftar Pengguna') ? 'active' : ''; ?>">
             <a class="nav-link" href="<?= base_url('admin/userlist'); ?>">
                 <i class="fas fa-users"></i>
                 <span>Daftar Pengguna</span></a>
         </li>

         <!-- Nav Item - Profile Admin -->
         <li class="nav-item <?= ($title == 'Profil Saya') ? 'active' : ''; ?>">
             <a class="nav-link" href="<?= base_url('admin/profile'); ?>">
                 <i class="fas fa-user"></i>
                 <span>Profil Saya</span></a>
         </li>

         <!-- Nav Item - Hasil Mining -->
         <li class="nav-item <?= ($title == 'Data Mining') ? 'active' : ''; ?>">
             <a class="nav-link" href="<?= base_url('mining/hitung'); ?>">
                 <i class="fas fa-chart-bar"></i>
                 <span>Hasil Mining</span></a>
         </li>

         <!-- Nav Item - Management data -->
         <li class="nav-item <?= ($title == 'Management Data' || $title == 'Data Gejala' || $title == 'Data Penyakit' || $title == 'Data Sample') ? 'active' : ''; ?>">
             <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                 <i class="fas fa-tasks"></i>
                 <span>Kelola Data</span>
             </a>
             <div id="collapseThree" class="collapse <?= ($title == 'Management Data' || $title == 'Data Gejala' || $title == 'Data Penyakit' || $title == 'Data Sample') ? 'show' : ''; ?>" aria-labelledby="headingThree" data-parent="#accordionSidebar">
                 <div class="bg-white py-2 collapse-inner rounded">
                     <a class="collapse-item <?= ($title == 'Data Gejala') ? 'active' : ''; ?>" href="<?= base_url('admin/gejala'); ?>">Data Gejala</a>
                     <a class="collapse-item <?= ($title == 'Data Penyakit') ? 'active' : ''; ?>" href="<?= base_url('admin/penyakit'); ?>">Data Penyakit</a>
                     <a class="collapse-item <?= ($title == 'Data Sample') ? 'active' : ''; ?>" href="<?= base_url('admin/datasample'); ?>">Data Sample</a>
                 </div>
             </div>
         </li>

          <!-- Nav Item - Decission Tree -->
          <li class="nav-item <?= ($title == 'Decision Tree') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?= base_url('admin/decisiontree'); ?>">
                  <i class="fas fa-code-branch"></i>
                  <span>Pohon Keputusan</span></a>
          </li>

          <li class="nav-item <?= ($title == 'Data Artikel') ? 'active' : ''; ?>">
              <a class="nav-link" href="<?= base_url('admin/artikel'); ?>">
                  <i class="fas fa-newspaper"></i>
                  <span>Artikel</span></a>
          </li>


     <?php elseif (in_groups('user')) : ?>

         <!-- Menu User -->

         <!-- Nav Item - Dashboard User-->
         <li class="nav-item <?= ($title == 'Dashboard') ? 'active' : ''; ?>">
             <a class="nav-link" href="<?= base_url('user/index'); ?>">
                 <i class="fas fa-tachometer-alt"></i>
                 <span>Dashboard</span></a>
         </li>


         <!-- Nav Item - Diagnosis -->
         <li class="nav-item <?= ($title == 'Diagnosis') ? 'active' : ''; ?>">
             <a class="nav-link" href="<?= base_url('user/diagnosis'); ?>">
                 <i class="fas fa-stethoscope"></i>
                 <span>Konsultasi</span></a>
         </li>



     <?php endif; ?>


     <?php if (in_groups('user')) : ?>
         <!-- Nav Item - My Profile -->
         <li class="nav-item <?= ($title == 'Profil Saya') ? 'active' : ''; ?>">
             <a class="nav-link" href="<?= base_url('user/profile'); ?>">
                 <i class="fas fa-user"></i>
                 <span>Profil Saya</span></a>
         </li>
     <?php endif; ?>

     <!-- Nav Item - Logout -->
     <li class="nav-item">
         <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
             <i class="fas fa-sign-out-alt"></i>
             <span>Keluar</span></a>
     </li>

     <!-- Divider -->
     <hr class="sidebar-divider d-none d-md-block">

     <!-- Sidebar Toggler (Sidebar) -->
     <div class="text-center d-none d-md-inline">
         <button class="rounded-circle border-0" id="sidebarToggle" type="button" aria-label="Perkecil atau tampilkan menu"></button>
     </div>

 </ul>