<template>
  <div class="home">
    <!-- ========================================== -->
    <!-- ส่วนที่ 1: หน้าสำหรับ ADMIN (เมื่อล็อกอินแล้ว) -->
    <!-- ========================================== -->
    <div v-if="isAdmin" class="admin-dashboard py-5 bg-light min-vh-100">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
          <div>
            <h2 class="fw-bold text-dark mb-1">แผงควบคุมผู้ดูแลระบบ</h2>
            <p class="text-secondary">สรุปภาพรวมระบบและกิจกรรมล่าสุด</p>
          </div>
          <div class="text-end">
            <span class="badge bg-primary rounded-pill px-3 py-2">Admin Online</span>
          </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                  <div>
                    <h6 class="opacity-75">ลูกค้าทั้งหมด</h6>
                    <h2 class="fw-bold mb-0">{{ stats.total }}</h2>
                  </div>
                  <i class="bi bi-people-fill fs-1 opacity-50"></i>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                  <div>
                    <h6 class="opacity-75">เชื่อมต่อฐานข้อมูล</h6>
                    <h2 class="fw-bold mb-0">Active</h2>
                  </div>
                  <i class="bi bi-hdd-network-fill fs-1 opacity-50"></i>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                  <div>
                    <h6 class="opacity-75">เวอร์ชั่นระบบ</h6>
                    <h2 class="fw-bold mb-0">v3.0.1</h2>
                  </div>
                  <i class="bi bi-lightning-charge-fill fs-1 opacity-50"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions & Recent Info -->
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">เมนูจัดการด่วน</h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <router-link to="/manage" class="btn btn-outline-primary w-100 py-3 rounded-3 text-start">
                      <i class="bi bi-person-gear me-2"></i> ไปหน้าจัดการสมาชิก
                    </router-link>
                  </div>
                  <div class="col-md-6">
                    <button class="btn btn-outline-secondary w-100 py-3 rounded-3 text-start" @click="exportData">
                      <i class="bi bi-file-earmark-arrow-down me-2"></i> ส่งออกข้อมูลลูกค้า (CSV)
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
             <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100">
               <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                 <h5>ยินดีต้อนรับ Admin!</h5>
                 <p class="small opacity-75">คุณสามารถจัดการข้อมูลลูกค้าทั้งหมดได้จากเมนูด้านซ้ายหรือปุ่มจัดการด่วน</p>
                 <button class="btn btn-light rounded-pill btn-sm mx-auto px-4" @click="logout">ออกจากระบบ</button>
               </div>
             </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========================================== -->
    <!-- ส่วนที่ 2: หน้าสำหรับผู้เยี่ยมชม (ตอนไม่ได้ล็อกอิน) -->
    <!-- ========================================== -->
    <div v-else class="visitor-page">
      <div class="bg-primary text-white py-5 shadow-sm">
        <div class="container text-center py-5">
          <h1 class="display-4 fw-bold mb-3">Customer Management System</h1>
          <p class="lead mb-4">ระบบบริหารจัดการข้อมูลลูกค้าอัจฉริยะ เชื่อมต่อฐานข้อมูล MySQL เต็มรูปแบบ</p>
          <router-link to="/login" class="btn btn-light btn-lg rounded-pill px-5 shadow">เข้าสู่ระบบดูแลลูกค้า</router-link>
        </div>
      </div>

      <div class="container my-5">
        <div class="row g-4 text-center">
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 py-4 custom-card">
              <div class="display-6 text-primary mb-2"><i class="bi bi-people-fill"></i></div>
              <h5 class="fw-bold">จัดการลูกค้าง่ายดาย</h5>
              <p class="text-muted px-3">เพิ่ม แก้ไข และลบข้อมูลสมาชิกได้ในที่เดียว</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 py-4 custom-card">
              <div class="display-6 text-success mb-2"><i class="bi bi-shield-lock-fill"></i></div>
              <h5 class="fw-bold">ระบบปลอดภัย</h5>
              <p class="text-muted px-3">เข้าถึงข้อมูลเฉพาะผู้ดูแลระบบที่ได้รับอนุญาตเท่านั้น</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 py-4 custom-card">
              <div class="display-6 text-warning mb-2"><i class="bi bi-speedometer2"></i></div>
              <h5 class="fw-bold">ทำงานรวดเร็ว</h5>
              <p class="text-muted px-3">ประมวลผลผ่าน Vue.js 3 และ PHP API ทันใจ</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      isAdmin: false,
      stats: { total: 0 }
    }
  },
  mounted() {
    this.checkRole();
    if (this.isAdmin) {
      this.fetchStats();
    }
  },
  methods: {
    checkRole() {
      const role = localStorage.getItem('userRole');
      this.isAdmin = (role === 'admin');
    },
    async fetchStats() {
      try {
        const res = await axios.get('http://localhost/project-ict12267/php_api/get_customers.php');
        this.stats.total = res.data.length;
      } catch (err) {
        console.error("Fetch stats error:", err);
      }
    },
    logout() {
      localStorage.clear();
      window.location.reload();
    },
    exportData() {
      alert("ระบบกำลังเตรียมไฟล์ CSV...");
    }
  }
}
</script>

<style scoped>
.custom-card {
  transition: all 0.3s ease;
}
.custom-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important;
}
.admin-dashboard {
  background-color: #f8f9fa;
}
.rounded-4 {
  border-radius: 1rem !important;
}
</style>