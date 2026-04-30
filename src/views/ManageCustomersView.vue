<template>
  <div class="container py-5">
    <!-- ส่วนหัวของหน้าจัดการ -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold">แผงควบคุมผู้ดูแลระบบ</h2>
        <p class="text-muted small">จัดการข้อมูลลูกค้าสมาชิกในฐานข้อมูล labb</p>
      </div>
      <!-- ปุ่มเปิด Modal สำหรับเพิ่มข้อมูลใหม่ -->
      <button class="btn btn-success rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#adminModal" @click="resetForm">
        <i class="bi bi-plus-lg me-2"></i> เพิ่มลูกค้าใหม่
      </button>
    </div>

    <!-- ตารางแสดงข้อมูลลูกค้า -->
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="bg-dark text-white">
              <tr>
                <th class="ps-4 py-3" style="width: 10%">ID</th>
                <th style="width: 45%">ชื่อ-นามสกุล</th>
                <th style="width: 25%">เบอร์โทรศัพท์</th>
                <th class="text-center" style="width: 20%">การดำเนินการ</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="customer in customers" :key="customer.customer_id">
                <td class="ps-4 text-primary fw-medium">#{{ customer.customer_id }}</td>
                <td class="fw-bold text-dark">{{ customer.firstName }} {{ customer.lastName }}</td>
                <td>{{ customer.phone || '-' }}</td>
                <td class="text-center">
                  <div class="btn-group">
                    <button class="btn btn-outline-warning btn-sm px-3" data-bs-toggle="modal" data-bs-target="#adminModal" @click="editCustomer(customer)">
                      แก้ไข
                    </button>
                    <button class="btn btn-outline-danger btn-sm px-3" @click="deleteCustomer(customer.customer_id)">
                      ลบ
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="customers.length === 0">
                <td colspan="4" class="text-center py-5 text-muted">ไม่พบข้อมูลลูกค้าในระบบ...</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal (Popup) -->
    <div class="modal fade" id="adminModal" ref="adminModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
          <div class="modal-header border-0 py-3" :class="isEdit ? 'bg-warning' : 'bg-success text-white'">
            <h5 class="modal-title fw-bold">
              <i class="bi me-2" :class="isEdit ? 'bi-pencil-square' : 'bi-person-plus-fill'"></i>
              {{ isEdit ? 'แก้ไขข้อมูลลูกค้า' : 'เพิ่มลูกค้าใหม่' }}
            </h5>
            <button type="button" class="btn-close" :class="{'btn-close-white': !isEdit}" data-bs-dismiss="modal" aria-label="Close" id="closeModalBtn"></button>
          </div>
          <div class="modal-body p-4">
            <form @submit.prevent="submitForm">
              <div class="row g-3">
                <div class="col-6">
                  <label class="form-label small fw-bold">ชื่อ</label>
                  <input v-model="form.firstName" type="text" class="form-control bg-light border-0 shadow-none" required>
                </div>
                <div class="col-6">
                  <label class="form-label small fw-bold">นามสกุล</label>
                  <input v-model="form.lastName" type="text" class="form-control bg-light border-0 shadow-none" required>
                </div>
                <div class="col-12">
                  <label class="form-label small fw-bold">เบอร์โทรศัพท์</label>
                  <input v-model="form.phone" type="text" class="form-control bg-light border-0 shadow-none">
                </div>
                <template v-if="!isEdit">
                  <div class="col-12"><hr class="my-2"></div>
                  <div class="col-12">
                    <label class="form-label small fw-bold">กำหนด Username</label>
                    <input v-model="form.username" type="text" class="form-control bg-light border-0 shadow-none" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-bold">กำหนด Password</label>
                    <input v-model="form.password" type="password" class="form-control bg-light border-0 shadow-none" required>
                  </div>
                </template>
              </div>
              <div class="mt-4">
                <button type="submit" class="btn w-100 py-2 rounded-pill shadow-sm fw-bold" :class="isEdit ? 'btn-warning' : 'btn-success'">
                  {{ isEdit ? 'ยืนยันการแก้ไข' : 'บันทึกข้อมูลลูกค้า' }}
                </button>
              </div>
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
      customers: [],
      isEdit: false,
      form: { customer_id: '', firstName: '', lastName: '', phone: '', username: '', password: '' }
    }
  },
  mounted() {
    const role = localStorage.getItem('userRole');
    if (role !== 'admin') {
      alert('คุณไม่มีสิทธิ์เข้าถึงหน้านี้ กรุณาเข้าสู่ระบบ');
      this.$router.push('/login');
      return;
    }
    this.fetchCustomers();
  },
  methods: {
    async fetchCustomers() {
      try {
        const res = await axios.get('http://localhost/project-ict12267/php_api/get_customers.php');
        this.customers = res.data;
      } catch (err) {
        console.error("Fetch Error:", err);
      }
    },
    resetForm() {
      this.isEdit = false;
      this.form = { customer_id: '', firstName: '', lastName: '', phone: '', username: '', password: '' };
    },
    editCustomer(customer) {
      this.isEdit = true;
      this.form = { ...customer };
    },
   async submitForm() {
  try {
    const url = this.isEdit 
      ? 'http://localhost/project-ict12267/php_api/update_customer.php' 
      : 'http://localhost/project-ict12267/php_api/insert_customer.php';
    
    console.log("Sending data:", this.form); // ดูข้อมูลที่ส่งไป
    const res = await axios.post(url, this.form);
    console.log("Response:", res.data); // ดูค่าที่ PHP ตอบกลับมา

    if (res.data.status === 'success') {
      // ปิด Modal แบบนุ่มนวลด้วยการจำลองการคลิกปุ่ม x
      const closeBtn = document.getElementById('closeModalBtn');
      if (closeBtn) closeBtn.click();

      alert(res.data.message);
      
      // ใช้การโหลดข้อมูลใหม่แทนการรีโหลดทั้งหน้า (User Experience จะดีกว่า)
      await this.fetchCustomers(); 
      // หรือถ้าอยากรีโหลดจริงๆ ให้เปิดใช้บรรทัดล่างนี้:
      // window.location.reload(); 

    } else {
      // ถ้า PHP ส่ง status อื่นมา (เช่น error) ให้โชว์ message จาก PHP
      alert("เกิดข้อผิดพลาดจากเซิร์ฟเวอร์: " + (res.data.message || "ไม่มีข้อความตอบกลับ"));
    }
  } catch (err) {
    console.error("Critical Error:", err);
    // ถ้า axios พัง (เช่นต่อเน็ตไม่ได้ หรือ URL ผิด)
    alert("ไม่สามารถเชื่อมต่อกับ API ได้ (Network Error)");
  }
},
    async deleteCustomer(id) {
  if (confirm(`คุณต้องการลบลูกค้ารหัส #${id} ใช่หรือไม่?`)) {
    try {
      const res = await axios.post('http://localhost/project-ict12267/php_api/delete_customer.php', {
        customer_id: id
      });

      // ตรวจสอบ Response จาก PHP
      if (res.data.status === 'success') {
        alert(res.data.message);
        
        // วิธีที่ 1: ดึงข้อมูลใหม่ทันที (แนะนำ)
        await this.fetchCustomers(); 
        
        // วิธีที่ 2: ถ้ายังต้องการรีโหลดทั้งหน้าจริงๆ ให้ใช้:
        // window.location.reload();
      } else {
        // ถ้า PHP ส่ง error มาให้แสดงข้อความนั้น
        alert("เกิดข้อผิดพลาด: " + (res.data.message || "ไม่สามารถลบข้อมูลได้"));
      }
    } catch (err) {
      console.error("Delete Error:", err);
      alert("ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้");
    }
  }
}
  }
}
</script>

<style scoped>
.table-hover tbody tr:hover { background-color: #f8f9fa; transition: 0.2s; }
.card { border-radius: 1rem; }
.form-control:focus { background-color: #fff; border-color: #80bdff; }
</style>