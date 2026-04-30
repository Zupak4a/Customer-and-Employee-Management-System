<template>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <!-- ชื่อแบรนด์/โปรเจกต์ -->
      <router-link class="navbar-brand fw-bold" to="/">Customer Management</router-link>
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <router-link class="nav-link" to="/">หน้าแรก</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/customers">รายชื่อลูกค้า</router-link>
          </li>
          <!-- แสดงเมนูจัดการเมื่อมีการล็อกอิน (isLoggedIn เป็น true) -->
          <li class="nav-item" v-if="isLoggedIn">
            <router-link class="nav-link" to="/manage">จัดการข้อมูลลูกค้า</router-link>
          </li>
          <li class="nav-item" v-if="isLoggedIn">
            <router-link class="nav-link" to="/manage-employees">จัดการทีมงาน</router-link>
          </li>
        </ul>

        <div class="d-flex align-items-center">
          <!-- กรณีที่ล็อกอินแล้ว: แสดงชื่อและปุ่ม Logout -->
          <div v-if="isLoggedIn" class="d-flex align-items-center">
            <span class="text-light me-3 small" style="cursor: pointer;" @click="$router.push('/profile')">
              <i class="bi bi-person-circle me-1"></i> สวัสดี, {{ userName }}
            </span>
            <button @click="handleLogout" class="btn btn-outline-danger btn-sm rounded-pill px-3">
              ออกจากระบบ
            </button>
          </div>

          <!-- กรณีที่ยังไม่ได้ล็อกอิน: แสดงปุ่ม Login -->
          <router-link v-else to="/login" class="btn btn-primary btn-sm rounded-pill px-4">
            เข้าสู่ระบบ
          </router-link>
        </div>
      </div>
    </div>
  </nav>

  <router-view />
</template>

<script>
export default {
  data() {
    return {
      isLoggedIn: false,
      userName: ''
    }
  },
  mounted() {
    // ตรวจสอบสถานะทันทีเมื่อโหลดหน้าเว็บ
    this.checkLoginStatus();
  },
  methods: {
    checkLoginStatus() {
      // ดึงข้อมูลที่บันทึกไว้จาก localStorage
      const role = localStorage.getItem('userRole');
      const name = localStorage.getItem('userName');
      
      if (role && name) {
        this.isLoggedIn = true;
        this.userName = name;
      } else {
        this.isLoggedIn = false;
        this.userName = '';
      }
    },
    handleLogout() {
      if (confirm('คุณต้องการออกจากระบบใช่หรือไม่?')) {
        // ล้างข้อมูลทั้งหมดใน Storage
        localStorage.clear();
        this.isLoggedIn = false;
        this.userName = '';
        
        // กลับไปหน้าแรกและ Reload เพื่อรีเซ็ตระบบทั้งหมด
        window.location.href = '/';
      }
    }
  },
  // ใช้ watch เพื่อคอยตรวจสอบเมื่อมีการเปลี่ยนหน้า
  watch: {
    '$route'() {
      this.checkLoginStatus();
    }
  }
}
</script>

<style>
/* คงสไตล์เดิมที่คุณชอบไว้ */
.navbar {
  padding: 0.8rem 0;
}
.nav-link {
  font-weight: 500;
}
/* เพิ่ม effect ตอนชี้ชื่อผู้ใช้เล็กน้อย */
.text-light:hover {
  color: #0d6efd !important;
  transition: 0.2s;
}
</style>