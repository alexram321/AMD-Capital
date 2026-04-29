import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      redirect: '/prospectos',
    },
    {
      path: '/prospectos',
      name: 'prospectos.index',
      component: () => import('@/views/ProspectosView.vue'),
    },
    {
      path: '/prospectos/nuevo',
      name: 'prospectos.create',
      component: () => import('@/views/ProspectoFormView.vue'),
    },
    {
      path: '/prospectos/:id/editar',
      name: 'prospectos.edit',
      component: () => import('@/views/ProspectoFormView.vue'),
    },
    {
      path: '/prospectos/:id',
      name: 'prospectos.show',
      component: () => import('@/views/ProspectoFormView.vue'),
    },
  ],
})

export default router
