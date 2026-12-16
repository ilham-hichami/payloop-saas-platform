<template>
  <div class="chart-wrapper">
    <Bar :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Tooltip,
  Legend,
} from 'chart.js'
import { Bar } from 'vue-chartjs'

ChartJS.register(CategoryScale, LinearScale, BarElement, Tooltip, Legend)

const props = defineProps({
  labels:   { type: Array, required: true },
  datasets: { type: Array, required: true },
})

const chartData = {
  labels: props.labels,
  datasets: props.datasets.map((ds) => ({
    label:           ds.label,
    data:            ds.data,
    backgroundColor: ds.color || '#7c3aed',
    borderRadius:    6,
    barThickness:    28,
  })),
}

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: {
      backgroundColor: '#172033',
      padding: 12,
      cornerRadius: 8,
    },
  },
  scales: {
    x: {
      grid:   { display: false },
      ticks:  { color: '#9ca3af', font: { size: 11 } },
      border: { display: false },
    },
    y: {
      grid:   { color: '#f0eef4' },
      ticks:  { color: '#9ca3af', font: { size: 11 } },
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