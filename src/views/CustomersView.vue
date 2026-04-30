<template>
  <div class="container py-5">
    <div class="row mb-4">
      <div class="col-12 text-center">
        <h2 class="fw-bold text-dark mb-1">รายชื่อลูกค้าสมาชิก</h2>
        <p class="text-muted">ตรวจสอบข้อมูลรายชื่อลูกค้าทั้งหมดในระบบ</p>
      </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-secondary">
              <tr>
                <th class="ps-4 py-3 text-uppercase fs-7 fw-bold" style="width: 15%">ID</th>
                <th class="py-3 text-uppercase fs-7 fw-bold" style="width: 50%">ชื่อ-นามสกุล</th>
                <th class="py-3 text-uppercase fs-7 fw-bold" style="width: 35%">เบอร์โทรศัพท์</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="customer in customers" :key="customer.customer_id" class="border-bottom">
                <td class="ps-4 fw-medium text-primary">#{{ customer.customer_id }}</td>
                <td>
                  <div class="d-flex align-items-center">
                    
                    <span class="fw-bold text-dark">{{ customer.firstName }} {{ customer.lastName }}</span>
                  </div>
                </td>
                <td>
                  <span class="text-muted"><i class="bi bi-telephone me-2"></i>{{ customer.phone || 'ไม่ระบุ' }}</span>
                </td>
              </tr>
              
              <tr v-if="customers.length === 0">
                <td colspan="3" class="text-center py-5 text-muted">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  กำลังดึงข้อมูลลูกค้า...
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'CustomersView',
  data() {
    return {
      customers: [] 
    }
  },
  mounted() {
    this.fetchCustomers();
  },
  methods: {
    async fetchCustomers() {
      try {
        const response = await axios.get('http://localhost/project-ict12267/php_api/get_customers.php');
        this.customers = response.data;
      } catch (error) {
        console.error("เกิดข้อผิดพลาดในการดึงข้อมูล:", error);
      }
    }
  }
}
</script>

<style scoped>
.fs-7 { font-size: 0.8rem; }
.bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); }
.avatar-sm { width: 40px; height: 40px; font-weight: bold; }
.table-hover tbody tr:hover { background-color: #fbfcfe; transition: 0.2s; }
</style>