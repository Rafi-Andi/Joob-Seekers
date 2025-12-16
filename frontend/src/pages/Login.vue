<script setup>
import url from '@/lib/url'
import router from '@/router'
import axios from 'axios'
import { ref } from 'vue'

const formLogin = ref({
  id_card_number: '',
  password: '',
})

const token = localStorage.getItem('token')

if(token){
  router.push({name: 'DashboardIndex'})
}

const isLoading = ref(false)

const handleLogin = async () => {
  try {
    isLoading.value = true
    const response = await axios.post(`${url}/api/v1/auth/login`, formLogin.value)
    localStorage.setItem('token', response.data.token)
    localStorage.setItem('user', JSON.stringify(response.data))
    console.log(response.data.token)
    console.log(response)
    alert('Login success')
    formLogin.value.id_card_number = ''
    formLogin.value.password = ''

    router.push({name: 'DashboardIndex'})
  } catch (error) {
    console.log(error)
    alert(error.response.data.message)
    formLogin.value.id_card_number = ''
    formLogin.value.password = ''
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div>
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
              <a class="nav-link" href="#">Login</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main>
      <!-- S: Header -->
      <header class="jumbotron">
        <div class="container text-center">
          <h1 class="display-4">Job Seekers Platform</h1>
        </div>
      </header>
      <!-- E: Header -->

      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <form class="card card-default" @submit.prevent="handleLogin()">
              <div class="card-header">
                <h4 class="mb-0">Login</h4>
              </div>
              <div class="card-body">
                <div class="form-group row align-items-center">
                  <div class="col-4 text-right">ID Card Number</div>
                  <div class="col-8">
                    <input type="text" v-model="formLogin.id_card_number" class="form-control" placeholder="ID Card Number"/>
                  </div>
                </div>
                <div class="form-group row align-items-center">
                  <div class="col-4 text-right">Password</div>
                  <div class="col-8">
                    <input v-model="formLogin.password" type="password" class="form-control" placeholder="Password"/>
                  </div>
                </div>
                <div class="form-group row align-items-center mt-4">
                  <div class="col-4"></div>
                  <div class="col-8">
                    <button class="btn btn-primary">{{ isLoading ? 'Loading..' : 'Login' }}</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </main>

    <!-- S: Footer -->
    <footer>
      <div class="container">
        <div class="text-center py-4 text-muted">Copyright &copy; 2023 - Web Tech ID</div>
      </div>
    </footer>
    <!-- E: Footer -->
  </div>
</template>
