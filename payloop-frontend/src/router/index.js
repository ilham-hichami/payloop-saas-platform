import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('../views/LandingPage.vue')
    },
    {
      path: '/pricing',
      name: 'pricing',
      component: () => import('../views/PricingPage.vue')
    },
    {
      path: '/checkout',
      name: 'checkout',
      component: () => import('../views/CheckoutPage.vue')
    },
    {
      path: '/payment',
      name: 'payment',
      component: () => import('../views/PaymentPage.vue')
    },
    {
  path: '/payment/success',
  name: 'payment-success',
  component: () => import('../views/PaymentSuccess.vue')
},
{
  path: '/payment/failed',
  name: 'payment-failed',
  component: () => import('../views/PaymentFailed.vue')
},
{
  path: '/login',
  name: 'login',
  component: () => import('../views/Login.vue')
},
{
  path: '/dashboard',
  name: 'dashboard',
  component: () => import('../views/Dashboard.vue')
},
{ path: '/factures', component: () => import('@/views/Factures.vue') },
{
  path: '/pay/:token',
  name: 'pay-invoice',
  component: () => import('@/views/PayInvoice.vue')
},
{
  path: '/paiements',
  name: 'paiements',
  component: () => import('@/views/Paiements.vue')
},
  ]
})

export default router