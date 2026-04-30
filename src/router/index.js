import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

// ตัวอย่างการตั้งค่าในไฟล์ router/index.js
const routes = [
  {
    path: '/',
    name: 'home',
    component: HomeView
  },
  {
    path: '/customers', // เส้นทางนี้ต้องตรงกับที่ใส่ใน to="/customers"
    name: 'customers',
    component: () => import('../views/CustomersView.vue')
  },

  {
    path: '/login', 
    name: 'Login',
    component: () => import('../views/LoginView.vue')
  },
  {
    path: '/manage',
    name: 'ManageCustomers',
    component: () => import('../views/ManageCustomersView.vue'),
    // เพิ่มการเช็คก่อนเข้าหน้าจอ
    beforeEnter: (to, from, next) => {
      if (localStorage.getItem('userRole') === 'admin') {
        next(); // อนุญาตให้เข้า
      } else {
        next('/login'); // ดีดไปหน้า Login
      }
    }
  },{
  path: '/profile',
  name: 'Profile',
  component: () => import('../views/ProfileView.vue'),
  beforeEnter: (to, from, next) => {
    if (localStorage.getItem('userRole')) {
      next();
    } else {
      next('/login');
    }
  }
},
{
    path: '/manage-employees',
    name: 'ManageEmployees',
    component: () => import('../views/ManageEmployeesView.vue'),
    // เช็คสิทธิ์แอดมินก่อนเข้าเหมือนเดิม
    beforeEnter: (to, from, next) => {
      if (localStorage.getItem('userRole') === 'admin') next();
      else next('/login');
    }
  }
]


const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

export default router
