<template>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
          <!-- ส่วนหัวการ์ดสีน้ำเงินเข้ม -->
          <div class="bg-dark py-4 text-center">
            <i class="bi bi-person-badge-fill text-white" style="font-size: 5rem;"></i>
          </div>
          
          <div class="card-body p-4 text-center">
            <h3 class="fw-bold text-dark mb-1">ข้อมูลโปรไฟล์</h3>
            <p class="text-muted small">สถานะ: <span class="text-success fw-bold">ออนไลน์ (Online)</span></p>
            
            <hr class="my-4">
            
            <div class="text-start px-3">
              <div class="mb-3">
                <label class="small text-secondary fw-bold text-uppercase">ชื่อผู้ดูแลระบบ</label>
                <div class="fs-5 fw-bold text-primary">{{ userName }}</div>
              </div>
              <div class="mb-3">
                <label class="small text-secondary fw-bold text-uppercase">ระดับสิทธิ์ (Role)</label>
                <div>
                  <span class="badge bg-danger rounded-pill px-3">{{ userRole }}</span>
                </div>
              </div>
              <div class="mb-1">
                <label class="small text-secondary fw-bold text-uppercase">ระบบปฏิบัติการ</label>
                <p class="text-dark small"><i class="bi bi-hdd-network me-1"></i> เชื่อมต่อผ่าน Localhost</p>
              </div>
            </div>

            <div class="d-grid gap-2 mt-4">
              <button @click="$router.push('/manage')" class="btn btn-primary rounded-pill py-2 fw-bold shadow-sm">
                เข้าสู่หน้าจัดการลูกค้า
              </button>
              <button @click="logout" class="btn btn-outline-danger border-0 small">
                ออกจากระบบ
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      userName: '',
      userRole: ''
    }
  },
  mounted() {
    // บังคับดึงข้อมูลทันทีเมื่อโหลด Component นี้
    this.loadUserData();
  },
  methods: {
    loadUserData() {
      const name = localStorage.getItem('userName');
      const role = localStorage.getItem('userRole');

      if (name && role) {
        this.userName = name;
        this.userRole = role;
      } else {
        // ถ้าไม่มีข้อมูล ให้ดีดกลับไปหน้า Login
        this.$router.push('/login');
      }
    },
    logout() {
      localStorage.clear();
      window.location.href = '/login';
    }
  }
}
</script>

<style scoped>
.card {
  transition: 0.3s;
}
.badge {
  font-size: 0.9rem;
}
</style>