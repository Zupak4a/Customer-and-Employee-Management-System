<template>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold text-dark">จัดการทีมผู้ดูแลระบบ</h2>
        <p class="text-muted small">เพิ่มหรือลบสมาชิกในกลุ่มที่มีสิทธิ์เข้าใช้งานระบบหลังบ้าน</p>
      </div>
      <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#empModal" @click="resetForm">
        <i class="bi bi-person-plus-fill me-2"></i> เพิ่มพนักงานใหม่
      </button>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
          <thead class="bg-primary text-white">
            <tr>
              <th class="ps-4 py-3">ID</th>
              <th>ชื่อผู้ใช้งาน (Username)</th>
              <th>ระดับสิทธิ์</th>
              <th class="text-center">การดำเนินการ</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="emp in employees" :key="emp.emp_id">
              <td class="ps-4">#{{ emp.emp_id }}</td>
              <td class="fw-bold">{{ emp.username }}</td>
              <td><span class="badge bg-info text-dark rounded-pill">{{ emp.role || 'admin' }}</span></td>
              <td class="text-center">
                <button class="btn btn-outline-danger btn-sm px-3" @click="deleteEmployee(emp.emp_id)">ลบ</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal เพิ่มพนักงาน -->
    <div class="modal fade" id="empModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
          <div class="modal-header bg-primary text-white border-0">
            <h5 class="modal-title fw-bold">เพิ่มสมาชิกในกลุ่ม</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" id="closeEmpModal"></button>
          </div>
          <div class="modal-body p-4">
            <form @submit.prevent="addEmployee">
              <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input v-model="form.username" type="text" class="form-control bg-light border-0" required placeholder="เช่น ict_member1">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input v-model="form.password" type="password" class="form-control bg-light border-0" required placeholder="รหัสผ่านสำหรับเพื่อนในกลุ่ม">
              </div>
              <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill mt-3 shadow-sm">บันทึกข้อมูลสมาชิก</button>
            </form>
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
      employees: [],
      form: { username: '', password: '', role: 'admin' }
    }
  },
  mounted() {
    this.fetchEmployees();
  },
  methods: {
    async fetchEmployees() {
      const res = await axios.get('http://localhost/project-ict12267/php_api/get_employees.php');
      this.employees = res.data;
    },
    resetForm() {
      this.form = { username: '', password: '', role: 'admin' };
    },
    async addEmployee() {
      const res = await axios.post('http://localhost/project-ict12267/php_api/insert_employee.php', this.form);
      if (res.data.status === 'success') {
        alert("เพิ่มเพื่อนในกลุ่มเรียบร้อย!");
        document.getElementById('closeEmpModal').click();
        window.location.reload();
      }
    },
    async deleteEmployee(id) {
  if (confirm('คุณต้องการลบสมาชิกคนนี้ใช่หรือไม่?')) {
    try {
      // ตรวจสอบ URL ว่าพิมพ์ชื่อไฟล์ถูกเป๊ะๆ หรือไม่
      const res = await axios.post('http://localhost/project-ict12267/php_api/delete_employee.php', {
        emp_id: id  // ต้องเป็น emp_id ตามที่เขียนใน PHP
      });
      
      if (res.data.status === 'success') {
        alert(res.data.message);
        window.location.reload(); // รีโหลดหน้าจอเพื่ออัปเดตตาราง
      }
    } catch (err) {
      console.error(err);
      alert("เกิดข้อผิดพลาด: ไม่สามารถติดต่อ Server ได้");
    }
  }
}
  }
}
</script>