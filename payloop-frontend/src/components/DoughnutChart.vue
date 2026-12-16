<template>
  <div class="chart-wrapper">
    <Doughnut :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import {
  Chart as ChartJS,
  ArcElement,
  Tooltip,
  Legend,
} from 'chart.js'
import { Doughnut } from 'vue-chartjs'

ChartJS.register(ArcElement, Tooltip, Legend)

const props = defineProps({
  labels:   { type: Array, required: true },
  datasets: { type: Array, required: true },
})

const chartData = {
  labels: props.labels,
  datasets: [
    {
      data: props.datasets[0].data,
      backgroundColor: [
        '#16a34a',   // Payées - vert
        '#f59e0b',   // En attente - orange
        '#dc2626',   // En retard - rouge
        '#9ca3af',   // Annulées - gris
      ],
      borderColor: '#ffffff',
      borderWidth: 3,
      hoverOffset: 8,
    },
  ],
}

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  cutout: '70%',
  plugins: {
    legend: {
      position: 'bottom',
      labels: {
        padding: 15,
        font: { size: 12 },
        color: '#6b7280',
        usePointStyle: true,
        pointStyle: 'circle',
      },
    },
    tooltip: {
      backgroundColor: '#172033',
      padding: 12,
      cornerRadius: 8,
      callbacks: {
        label: (ctx) => `  ${ctx.label}: ${ctx.parsed}`,
      },
    },
  },
}
</script>

<style scoped>
.chart-wrapper {
  position: relative;
  height: 280px;
  width: 100%;
}
</style>