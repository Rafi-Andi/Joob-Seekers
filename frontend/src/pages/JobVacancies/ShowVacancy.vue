<script setup>
import { useRoute } from 'vue-router'

const route = useRoute()
const id = route.params.id

import axios from 'axios'
import { onMounted, ref } from 'vue'

import url from '@/lib/url'
import router from '@/router'

const token = localStorage.getItem('token')
const detailVacancies = ref(null)

const getdetailVacancies = async () => {
  const response = await axios.get(`${url}/api/v1/job_vacancies/${id}?token=${token}`)
  detailVacancies.value = response.data.vacancy
  console.log(response)
  console.log(detailVacancies.value)
}

const selectedPositionId = ref([])
const notes = ref('')
const apply = async () => {
  try {
    const response = await axios.post(`${url}/api/v1/applications?token=${token}`, {
      notes: notes.value,
      vacancy_id: id,
      positions: selectedPositionId.value,
    })
    alert(response.data.message)
    router.push({name: 'DashboardIndex'})
  } catch (error) {
    alert(error.response.data.message)
  }
}

onMounted(() => {
  getdetailVacancies()
})
</script>

<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container text-center">
        <div>
          <h1 class="display-4">{{ detailVacancies?.company }}</h1>
          <span class="text-muted">{{ detailVacancies?.address }}</span>
        </div>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <div class="row mb-3">
        <div class="col-md-12">
          <div class="form-group">
            <h3>Description</h3>
            {{ detailVacancies?.address }}
          </div>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-12">
          <div class="form-group">
            <h3>Select position</h3>
            <table class="table table-bordered table-hover table-striped">
              <tr>
                <th width="1">#</th>
                <th>Position</th>
                <th>Capacity</th>
                <th>Application / Max</th>
                <th rowspan="4" style="vertical-align: middle; white-space: nowrap" width="1">
                  <button @click="apply()" class="btn btn-primary btn-lg">
                    Apply for this job
                  </button>
                </th>
              </tr>
              <tr
                :class="{ 'table-warning': item.apply_capacity === item.capacity }"
                v-for="(item, index) in detailVacancies?.available_position"
                :key="index"
              >
                <td>
                  <input
                    type="checkbox"
                    :value="item?.id"
                    v-model="selectedPositionId"
                    :disabled="item.apply_capacity === item.capacity"
                  />
                </td>
                <td>{{ item?.position }}</td>
                <td>{{ item?.capacity }}</td>
                <td>{{ item?.apply_capacity }}/{{ item?.capacity }}</td>
              </tr>
            </table>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <div class="d-flex align-items-center mb-3">
              <label class="mr-3 mb-0">Notes for Company</label>
            </div>
            <textarea
              v-model="notes"
              class="form-control"
              cols="30"
              rows="6"
              placeholder="Explain why you should be accepted"
            ></textarea>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>
