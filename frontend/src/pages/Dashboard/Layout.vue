<script setup>
import url from '@/lib/url'
import router from '@/router'
import axios from 'axios'

const user = JSON.parse(localStorage.getItem('user'))
const token = localStorage.getItem('token')
const name = user?.name

if (!token) {
  router.push({ name: 'Login' })
}

const handleLogout = async () => {
  try {
    const response = await axios.post(`${url}/api/v1/auth/logout?token=${token}`)
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    router.push({name: 'Login'})
    alert('logout success')
  } catch (error) {
    alert('Gagal Logout', error.response.data.message)
  }
}
</script>

<template>
  <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-primary">
    <div class="container">
      <a class="navbar-brand" href="#">Job Seekers Platform</a>
      <button
        class="navbar-toggler"
        type="button"
        data-toggle="collapse"
        data-target="#navbarsExampleDefault"
        aria-controls="navbarsExampleDefault"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarsExampleDefault">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <router-link class="nav-link" :to="{name: 'DashboardIndex'}">{{ name }}</router-link>
          </li>
          <li @click="handleLogout()" style="cursor: pointer;" class="nav-item">
            <p class="nav-link" href="#">Logout</p>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <router-view></router-view>

  <!-- S: Footer -->
  <footer>
    <div class="container">
      <div class="text-center py-4 text-muted">Copyright &copy; 2023 - Web Tech ID</div>
    </div>
  </footer>
  <!-- E: Footer -->
</template>
