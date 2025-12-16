<script setup>
import url from '@/lib/url'
import router from '@/router'
import axios from 'axios'
import { onMounted, ref, watch } from 'vue'
const token = localStorage.getItem('token')
const categories = ref(null)

const work_experience = ref(true)

const getCategory = async () => {
  const response = await axios.get(`${url}/api/v1/category?token=${token}`)
  categories.value = response.data.job_category
  console.log(categories.value)
}

const formValidation = ref({
  job_category_id: 1,
  job_position: '',
  reason_accepted: '',
  work_experience: '',
})

const loading = ref(false)

const handleValidation = async () => {
  try {
    loading.value = true
    console.log(formValidation.value)
    const response = await axios.post(
      `${url}/api/v1/validations?token=${token}`,
      formValidation.value,
    )
    alert(response.data.message)
    router.push({ name: 'DashboardIndex' })
  } catch (error) {
    alert(error.response.data.message)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  getCategory()
})
</script>

<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container">
        <h1 class="display-4">Request Data Validation</h1>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <form @submit.prevent="handleValidation()">
        <div class="row mb-4">
          <div class="col-md-6">
            <div class="form-group">
              <div class="d-flex align-items-center mb-3">
                <label class="mr-3 mb-0">Job Category</label>
                <select class="form-control-sm" v-model="formValidation.job_category_id">
                  <option v-for="(item, index) in categories" :key="index" :value="item?.id">
                    {{ item.job_category }}
                  </option>
                </select>
              </div>
              <textarea
                v-model="formValidation.job_position"
                class="form-control"
                cols="30"
                rows="5"
                placeholder="Job position sparate with , (comma)"
              ></textarea>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <div class="d-flex align-items-center mb-3">
                <label class="mr-3 mb-0">Work Experiences ?</label>
                <select class="form-control-sm" v-model="work_experience">
                  <option :value="true">Yes, I have</option>
                  <option :value="false">No</option>
                </select>
              </div>
              <textarea
              v-if="work_experience"
                v-model="formValidation.work_experience"
                class="form-control"
                cols="30"
                rows="5"
                placeholder="Describe your work experiences"
              ></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <div class="d-flex align-items-center mb-3">
                <label class="mr-3 mb-0">Reason Accepted</label>
              </div>
              <textarea
                v-model="formValidation.reason_accepted"
                class="form-control"
                cols="30"
                rows="6"
                placeholder="Explain why you should be accepted"
              ></textarea>
            </div>
          </div>
        </div>

        <button class="btn btn-primary">{{ loading ? 'Loading..' : 'Send Request' }}</button>
      </form>
    </div>
  </main>
</template>
