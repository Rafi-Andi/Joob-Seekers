<script setup>
import url from '@/lib/url'
import router from '@/router'
import axios from 'axios'
import { onMounted, ref } from 'vue'
const token = localStorage.getItem('token')

const validationData = ref(null)
const myApplication = ref(null)

const getValidationData = async () => {
  try {
    const response = await axios.get(`${url}/api/v1/validations?token=${token}`)
    validationData.value = response.data.validations
    console.log(response)
  } catch (error) {
    if (error.status === 401) {
      router.push({ name: 'Login' })
      localStorage.removeItem('token')
    }
  }
}

const getMyApplication = async () => {
  const response = await axios.get(`${url}/api/v1/applications?token=${token}`)
  myApplication.value = response.data.vacancies
}

onMounted(() => {
  getValidationData()
  getMyApplication()
})
</script>

<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container">
        <h1 class="display-4">Dashboard</h1>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <!-- S: Data Validation Section -->
      <section class="validation-section mb-5">
        <div class="section-header mb-3">
          <h4 class="section-title text-muted">My Data Validation</h4>
        </div>
        <div class="row">
          <!-- S: Link to Request Data Validation -->
          <div class="col-md-4" v-if="!validationData">
            <div class="card card-default">
              <div class="card-header">
                <h5 class="mb-0">Data Validation</h5>
              </div>
              <div class="card-body">
                <router-link :to="{ name: 'CreateValidation' }" class="btn btn-primary btn-block"
                  >+ Request validation</router-link
                >
              </div>
            </div>
          </div>
          <!-- E: Link to Request Data Validation -->
          <!-- S: Society Data Validation Box (Pending) -->
          <div class="col-md-4" v-if="validationData && validationData?.status === 'pending'">
            <div class="card card-default">
              <div class="card-header border-0">
                <h5 class="mb-0">Data Validation</h5>
              </div>
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tr>
                    <th>Status</th>
                    <td><span class="badge badge-info">Pending</span></td>
                  </tr>
                  <tr>
                    <th>Job Category</th>
                    <td class="text-muted">{{ validationData?.job_category?.job_category }}</td>
                  </tr>
                  <tr>
                    <th>Job Position</th>
                    <td class="text-muted">{{ validationData?.job_position }}</td>
                  </tr>
                  <tr>
                    <th>Reason Accepted</th>
                    <td class="text-muted">-</td>
                  </tr>
                  <tr>
                    <th>Validator</th>
                    <td class="text-muted">-</td>
                  </tr>
                  <tr>
                    <th>Validator Notes</th>
                    <td class="text-muted">-</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
          <!-- E: Society Data Validation Box (Pending) -->

          <!-- S: Society Data Validation Box (Accepted) -->
          <div
            class="col-md-4"
            v-else-if="validationData && (validationData?.status === 'accepted' || 'rejected')"
          >
            <div class="card card-default">
              <div class="card-header border-0">
                <h5 class="mb-0">Data Validation</h5>
              </div>
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tr>
                    <th>Status</th>
                    <td>
                      <span
                        class="badge badge-success"
                        :class="{ 'bg-danger': validationData?.status === 'declined' }"
                        >{{ validationData?.status }}</span
                      >
                    </td>
                  </tr>
                  <tr>
                    <th>Job Category</th>
                    <td class="text-muted">{{ validationData?.job_category?.job_category }}</td>
                  </tr>
                  <tr>
                    <th>Job Position</th>
                    <td class="text-muted">{{ validationData?.job_position }}</td>
                  </tr>
                  <tr>
                    <th>Reason Accepted</th>
                    <td class="text-muted">{{ validationData?.reason_accepted }}</td>
                  </tr>
                  <tr>
                    <th>Validator</th>
                    <td class="text-muted">{{ validationData?.validator?.name }}</td>
                  </tr>
                  <tr>
                    <th>Validator Notes</th>
                    <td class="text-muted">{{ validationData?.validator_notes }}</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
          <!-- E: Society Data Validation Box (Accepted) -->
          <div v-if="validationData"></div>
        </div>
      </section>
      <!-- E: Data Validation Section -->

      <!-- S: List Job Seekers Section -->
      <section class="validation-section mb-5">
        <div class="section-header mb-3">
          <div class="row">
            <div class="col-md-8">
              <h4 class="section-title text-muted">My Job Applications</h4>
            </div>
            <div class="col-md-4" v-if="validationData?.status === 'accepted'">
              <router-link :to="{ name: 'Vacancies' }" class="btn btn-primary btn-lg btn-block"
                >+ Add Job Applications</router-link
              >
            </div>
          </div>
        </div>
        <div class="section-body">
          <div class="row mb-4">
            <!-- S: Job Applications info -->
            <div class="col-md-12" v-if="validationData?.status !== 'accepted'">
              <div class="alert alert-warning">
                Your validation must be approved by validator to applying job.
              </div>
            </div>
            <!-- E: Job Applications info -->

            <!-- S: Job Applications Box (Registered) -->
            <div class="col-md-6" v-for="(item, index) in myApplication" :key="index">
              <div class="card card-default">
                <div class="card-header border-0">
                  <h5 class="mb-0">{{ item?.company }}</h5>
                </div>
                <div class="card-body p-0">
                  <table class="table table-striped mb-0">
                    <tr>
                      <th>Address</th>
                      <td class="text-muted">
                        {{ item?.address }}
                      </td>
                    </tr>
                    <tr>
                      <th>Position</th>
                      <td class="text-muted">
                        <ul>
                          <li v-for="(position, index) in item?.positions" :key="index">
                            {{ position?.position }}
                            <span
                              class="badge text-white"
                              :class="
                                position?.status === 'rejected'
                                  ? 'bg-danger'
                                  : position?.status === 'accepted'
                                    ? 'badge-success'
                                    : 'badge-info'
                              "
                              >{{ position?.status }}</span
                            >
                          </li>
                        </ul>
                      </td>
                    </tr>
                    <tr>
                      <th>Apply Date</th>
                      <td class="text-muted">{{ item?.date }}</td>
                    </tr>
                    <tr>
                      <th>Notes</th>
                      <td class="text-muted">{{ item?.notes }}</td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>
            <!-- S: Job Applications Box (Registered) -->
          </div>
        </div>
      </section>
      <!-- E: List Job Seekers Section -->
    </div>
  </main>
</template>
