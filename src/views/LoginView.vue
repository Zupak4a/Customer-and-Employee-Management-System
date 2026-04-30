<template>
  <div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 400px; width: 100%;">
      <div class="card-body p-5">
        <div class="text-center mb-4">
          <h3 class="fw-bold text-primary">พนักงานเข้าสู่ระบบ</h3>
          <p class="text-muted small">ระบบจัดการข้อมูลลูกค้า (Admin Panel)</p>
        </div>
        
        <form @submit.prevent="handleLogin">
          <div class="mb-3">
            <label class="form-label small fw-bold">Username</label>
            <input v-model="username" type="text" class="form-control form-control-lg bg-light border-0 shadow-none" placeholder="กรอกชื่อผู้ใช้" required>
          </div>
          <div class="mb-4">
            <label class="form-label small fw-bold">Password</label>
            <input v-model="password" type="password" class="form-control form-control-lg bg-light border-0 shadow-none" placeholder="กรอกรหัสผ่าน" required>
          </div>
          
          <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm rounded-pill py-2">
            เข้าสู่ระบบ
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      username: '',
      password: ''
    }
  },
  methods: {
    async handleLogin() {
      try {
        const response = await axios.post('http://localhost/project-ict12267/php_api/login.php', {
          username: this.username,
          password: this.password
        });

        if (response.data.status === 'success') {
          // บันทึกสถานะและ Role ลง LocalStorage เพื่อใช้ในหน้าอื่น ๆ
          localStorage.setItem('userRole', response.data.user.role);
          localStorage.setItem('userName', response.data.user.name);
          
          alert(response.data.message);
          
          // เปลี่ยนหน้าไปยังหน้าจัดการลูกค้า และทำการ Reload เพื่ออัปเดตสิทธิ์ isAdmin
          window.location.href = '/customers';
        } else {
          alert(response.data.message);
        }
      } catch (error) {
        console.error("Login Error:", error);
        alert("ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้");
      }
    }
  }
}
</script>