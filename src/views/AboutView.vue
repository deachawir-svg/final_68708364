<template>
  <div class="container mt-4">
    <div class="text-center mb-4">
      <a href="#" class="text-decoration-none" :class="{'fw-bold text-success': viewMode === 'table'}" @click.prevent="viewMode = 'table'">Employee</a> | 
      <a href="#" class="text-decoration-none" :class="{'fw-bold text-success': viewMode === 'grid'}" @click.prevent="viewMode = 'grid'">Show Employee</a>
      <h2 class="mt-3">Employee List</h2>
    </div>

    <div v-if="viewMode === 'table'">
      <button class="btn btn-primary mb-3" @click="openModal('add')">Add+</button>
      <table class="table table-striped table-hover align-middle">
        <thead class="table-primary text-center">
          <tr>
            <th>รูปภาพ</th>
            <th>รหัส</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>ที่อยู่</th>
            <th>เบอร์โทรศัพท์</th>
            <th>แก้ไข/ลบ</th>
          </tr>
        </thead>
        <tbody class="text-center">
          <tr v-for="emp in employees" :key="emp.emp_id">
            <td>
              <img v-if="emp.image" :src="apiUrl + 'uploads/' + emp.image" alt="Profile" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
            </td>
            <td>{{ String(emp.emp_id).padStart(8, '0') }}</td>
            <td>{{ emp.first_name }}</td>
            <td>{{ emp.last_name }}</td>
            <td>{{ emp.address }}</td>
            <td>{{ emp.phone }}</td>
            <td>
              <button class="btn btn-warning btn-sm me-2 text-white" @click="openModal('edit', emp)">Edit</button>
              <button class="btn btn-danger btn-sm" @click="deleteEmployee(emp.emp_id)">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="viewMode === 'grid'" class="row g-4">
      <div class="col-12 col-md-4" v-for="emp in employees" :key="emp.emp_id">
        <div class="card h-100 shadow-sm text-center p-3">
          <img v-if="emp.image" :src="apiUrl + 'uploads/' + emp.image" class="card-img-top mx-auto rounded" style="width: 150px; height: 150px; object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title">{{ emp.first_name }} {{ emp.last_name }}</h5>
            <p class="card-text text-primary">Phone: {{ emp.phone }}</p>
          </div>
        </div>
      </div>
    </div>

    <div v-if="isModalOpen" class="modal d-block" style="background: rgba(0,0,0,0.5);">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header text-center d-block">
            <h5 class="modal-title">{{ modalMode === 'add' ? 'Add Employee' : 'Edit Employee' }}</h5>
          </div>
          <div class="modal-body">
            <form @submit.prevent="saveEmployee">
              <input type="text" class="form-control mb-2" v-model="form.first_name" placeholder="First Name" required>
              <input type="text" class="form-control mb-2" v-model="form.last_name" placeholder="Last Name" required>
              <input type="text" class="form-control mb-2" v-model="form.address" placeholder="Address" required>
              <input type="text" class="form-control mb-2" v-model="form.phone" placeholder="Phone" required>
              <input type="file" class="form-control mb-3" @change="handleFileUpload">
              
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">{{ modalMode === 'add' ? 'Add' : 'Update' }}</button>
                <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

// ระบุ URL
const apiUrl = 'http://localhost/final_68708364/php_api/'; 

const employees = ref([]);
const viewMode = ref('table');
const isModalOpen = ref(false);
const modalMode = ref('add');

const form = ref({ emp_id: '', first_name: '', last_name: '', address: '', phone: '', image: null });

// ข้อ 2.1 ดึงข้อมูลมาแสดงผล
const fetchEmployees = async () => {
  try {
    const response = await fetch(apiUrl + 'api_employee.php');
    const result = await response.json();
    if (result.success) {
      employees.value = result.data;
    }
  } catch (error) {
    console.error('Error fetching data:', error);
  }
};

const handleFileUpload = (event) => {
  form.value.image = event.target.files[0];
};

const openModal = (mode, emp = null) => {
  modalMode.value = mode;
  isModalOpen.value = true;
  if (mode === 'edit' && emp) {
    form.value = { ...emp, image: null }; // โหลดข้อมูลเดิมใส่ Form
  } else {
    form.value = { emp_id: '', first_name: '', last_name: '', address: '', phone: '', image: null };
  }
};

const closeModal = () => {
  isModalOpen.value = false;
};

// เพิ่มและแก้ไขพนักงาน
const saveEmployee = async () => {
  const formData = new FormData();
  formData.append('action', modalMode.value); // 'add' หรือ 'update'
  if (modalMode.value === 'update') formData.append('emp_id', form.value.emp_id);
  formData.append('first_name', form.value.first_name);
  formData.append('last_name', form.value.last_name);
  formData.append('address', form.value.address);
  formData.append('phone', form.value.phone);
  if (form.value.image) formData.append('image', form.value.image);

  try {
    await fetch(apiUrl + 'api_employee.php', {
      method: 'POST',
      body: formData
    });
    closeModal();
    fetchEmployees(); // รีเฟรชข้อมูลใหม่
  } catch (error) {
    console.error('Error saving data:', error);
  }
};

// ข้อ 2.4 ลบพนักงาน
const deleteEmployee = async (id) => {
  if (confirm('Are you sure you want to delete this employee?')) {
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('emp_id', id);

    try {
      await fetch(apiUrl + 'api_employee.php', {
        method: 'POST',
        body: formData
      });
      fetchEmployees();
    } catch (error) {
      console.error('Error deleting data:', error);
    }
  }
};

// เรียกใช้ฟังก์ชันดึงข้อมูลเมื่อเปิดหน้าเว็บ
onMounted(() => {
  fetchEmployees();
});
</script>