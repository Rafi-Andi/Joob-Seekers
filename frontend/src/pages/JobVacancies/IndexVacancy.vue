<script setup>
import axios from 'axios'
import { onMounted, ref } from 'vue'

import url from '@/lib/url'

const token = localStorage.getItem('token')
const jobVacancies = ref(null)

const appliedVacancyIds = ref([])

const getJobVacancies = async () => {
  const response = await axios.get(`${url}/api/v1/job_vacancies?token=${token}`)
  jobVacancies.value = response.data.vacancies
  console.log(jobVacancies.value)
}

const getMyApplications = async () => {
  const res = await axios.get(`${url}/api/v1/applications?token=${token}`)
  appliedVacancyIds.value = res.data.vacancies.map((v) => v.id)
}

const isUnavailable = (vacancyId) => {
  return appliedVacancyIds.value.includes(vacancyId)
}

onMounted(() => {
  getJobVacancies()
  getMyApplications()
})
</script>

<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container">
        <h1 class="display-4">Job Vacancies</h1>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container mb-5">
      <div class="section-header mb-4">
        <h4 class="section-title text-muted font-weight-normal">List of Job Vacancies</h4>
      </div>

      <div class="section-body" v-for="(item, index) in jobVacancies" :key="index">
        <article class="spot" :class="{ unavailable: isUnavailable(item.id) }">
          <div class="row">
            <div class="col-5">
              <h5 class="text-primary">{{ item?.company }}</h5>
              <span class="text-muted">{{ item?.address }}</span>
            </div>
            <div class="col-4">
              <h5>Available Position (Capacity)</h5>
              <p
                v-for="(position, index) in item?.available_position"
                :key="index"
                class="text-muted"
              >
                {{ position?.position }}({{ position?.capacity }})
              </p>
            </div>
            <div class="col-3">
              <router-link
                :to="{ name: 'ShowVacancy', params: { id: item.id } }"
                class="btn btn-danger btn-lg btn-block"
                :class="isUnavailable(item.id) ? ['disabled', 'bg-success', 'text-sm'] : []"
              >
                {{ isUnavailable(item.id) ? 'have been submitted' : 'Detail / Apply' }}
              </router-link>
            </div>
          </div>
        </article>
      </div>
    </div>
  </main>
</template>
