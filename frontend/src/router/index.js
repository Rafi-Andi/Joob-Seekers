import Index from '@/pages/Dashboard/Index.vue'
import Layout from '@/pages/Dashboard/Layout.vue'
import IndexVacancy from '@/pages/JobVacancies/IndexVacancy.vue'
import ShowVacancy from '@/pages/JobVacancies/ShowVacancy.vue'
import Login from '@/pages/Login.vue'
import CreateValidation from '@/pages/Validation/CreateValidation.vue'
import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'Login',
      component: Login,
    },
    {
      path: '/dashboard',
      name: 'Dashboard',
      component: Layout,
      redirect: '/dashboard/index',
      children: [
        {
          path: 'index',
          name: 'DashboardIndex',
          component: Index
        },
        {
          path: 'vacancies',
          name: 'Vacancies',
          component: IndexVacancy,
        },
        {
          path: 'vacancies/:id',
          name: 'ShowVacancy',
          component: ShowVacancy,
        },
        {
          path: 'validation-create',
          name:'CreateValidation',
          component: CreateValidation
        }
      ],
    },
  ],
})

export default router
