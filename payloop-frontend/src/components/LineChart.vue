<template>
  <div class="chart-wrapper">
    <Line :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler,
} from 'chart.js'

import { Line } from 'vue-chartjs'

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
)

/* =====================================================
   PROPS
===================================================== */
const props = defineProps({
  labels: {
    type: Array,
    required: true,
  },
  datasets: {
    type: Array,
    required: true,
  },
})

/* =====================================================
   DATA
===================================================== */
const chartData = {
  labels: props.labels,
  datasets: props.datasets.map((ds) => ({
    label: ds.label,
    data: ds.data,
    borderColor: ds.color || '#7c3aed',
    backgroundColor: ds.bg || 'rgba(124, 58, 237, 0.08)',
    borderWidth: 2,
    tension: 0.4,
    fill: true,
    pointBackgroundColor: ds.color || '#7c3aed',
    pointBorderColor: '#fff',
    pointBorderWidth: 2,
    pointRadius: 4,
    pointHoverRadius: 6,
  })),
}

/* =====================================================
   OPTIONS
===================================================== */
const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,

  plugins: {
    legend: {
      display: false,
    },
    tooltip: {
      backgroundColor: '#172033',
      padding: 12,
      cornerRadius: 8,
      titleFont: { size: 13, weight: '600' },
      bodyFont: { size: 12 },
      callbacks: {
        label: (ctx) => {
          return `  ${ctx.dataset.label}: ${ctx.parsed.y.toLocaleString('fr-MA')} DH`
        },
      },
    },
  },

  scales: {
    x: {
      grid: {
        display: false,
      },
      ticks: {
        color: '#9ca3af',
        font: { size: 11 },
      },
      border: { display: false },
    },
    y: {
      grid: {
        color: '#f0eef4',
      },
      ticks: {
        color: '#9ca3af',
        font: { size: 11 },
        callback: (value) => value.toLocaleString('fr-MA') + ' DH',
      },
      border: { display: false },
    },
  },
}
</script>

<style scoped>
.chart-wrapper {
  position: relative;
  height: 260px;
  width: 100%;
}
</style>