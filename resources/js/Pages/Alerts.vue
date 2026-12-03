<template>
  <Layout title="Alertas">
    <div class="min-h-full bg-slate-50/80">
      <div class="w-full px-2 py-4 sm:px-4 sm:py-5 lg:px-5 lg:py-6">
        
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div class="border-l-4 border-emerald-600 px-5 py-6 sm:px-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
              <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Central de Alertas</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                  Histórico diário de ocorrências críticas nas armadilhas. Cada página exibe os alertas registrados em um único dia, do mais recente ao mais antigo.
                </p>
              </div>

              <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-56 xl:w-64">
                  <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Buscar dispositivo, MAC ou mensagem..."
                    class="h-11 w-full rounded-xl border border-slate-300 bg-white pl-10 pr-9 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                  />
                  <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                  </span>
                  <button
                    v-if="searchQuery"
                    type="button"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-slate-600"
                    title="Limpar busca"
                    aria-label="Limpar busca"
                    @click="searchQuery = ''"
                  >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>

                <select
                  v-model="typeFilter"
                  class="h-11 shrink-0 rounded-xl border border-slate-300 bg-white px-3.5 text-sm font-medium text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                  <option value="">Todos os tipos</option>
                  <option value="HIGH_INFESTATION">Infestação crítica</option>
                  <option value="LOW_BATTERY">Bateria baixa</option>
                </select>

                <select
                  v-model="statusFilter"
                  class="h-11 shrink-0 rounded-xl border border-slate-300 bg-white px-3.5 text-sm font-medium text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                  <option value="">Todos os status</option>
                  <option value="pending">Pendentes</option>
                  <option value="resolved">Resolvidos</option>
                </select>

                <button
                  v-if="pendingAlertsCount > 0"
                  type="button"
                  :disabled="isResolvingAll"
                  class="inline-flex h-11 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-emerald-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                  @click="resolveAllAlerts"
                >
                  <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                  Resolver pendentes ({{ pendingAlertsCount }})
                </button>
              </div>
            </div>
          </div>

          <div class="grid border-t border-slate-200 sm:grid-cols-4">
            <div class="flex items-center gap-4 px-5 py-4 sm:px-7">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
              </span>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total de Alertas</p>
                <p class="mt-0.5 text-xl font-bold text-slate-900">{{ alerts.length }}</p>
              </div>
            </div>

            <div class="flex items-center gap-4 border-t border-slate-200 px-5 py-4 sm:border-l sm:border-t-0 sm:px-7">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 9v7.5" />
                </svg>
              </span>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Dias com Alertas</p>
                <p class="mt-0.5 text-xl font-bold text-slate-900">{{ availableDays.length }}</p>
              </div>
            </div>

            <div class="flex items-center gap-4 border-t border-slate-200 px-5 py-4 sm:border-l sm:border-t-0 sm:px-7">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
              </span>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pendentes</p>
                <p class="mt-0.5 text-xl font-bold text-slate-900">{{ pendingAlertsCount }}</p>
              </div>
            </div>

            <div class="flex items-center gap-4 border-t border-slate-200 px-5 py-4 sm:border-l sm:border-t-0 sm:px-7">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
              </span>
              <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Infestação Crítica</p>
                <p class="mt-0.5 text-xl font-bold text-slate-900">{{ highInfestationCount }}</p>
              </div>
            </div>
          </div>
        </section>

        <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <h2 class="font-bold text-slate-900">Histórico de Ocorrências</h2>

            <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
              <div v-if="availableDays.length > 1" class="inline-flex items-center rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
                <button
                  type="button"
                  class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent"
                  :disabled="currentPage === 1"
                  title="Dia mais recente"
                  aria-label="Dia mais recente"
                  @click="goToPage(currentPage - 1)"
                >
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                  </svg>
                </button>

                <select
                  :value="currentPage"
                  class="h-8 cursor-pointer border-0 bg-transparent py-0 pl-2 pr-7 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-0"
                  aria-label="Selecionar data"
                  @change="goToPage(Number($event.target.value))"
                >
                  <option v-for="(day, idx) in availableDays" :key="day.key" :value="idx + 1">
                    {{ day.labelShort }} ({{ day.count }})
                  </option>
                </select>

                <button
                  type="button"
                  class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent"
                  :disabled="currentPage === totalPages"
                  title="Dia anterior (mais antigo)"
                  aria-label="Dia anterior"
                  @click="goToPage(currentPage + 1)"
                >
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                  </svg>
                </button>
              </div>

              <button
                v-if="hasActiveFilters"
                type="button"
                class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-600 shadow-sm transition hover:bg-emerald-50 hover:text-emerald-800"
                @click="clearFilters"
              >
                Limpar filtros
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" d="m7 7 10 10M17 7 7 17" />
                </svg>
              </button>
            </div>
          </div>

          <template v-if="paginatedAlerts.length">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                  <tr>
                    <th scope="col" class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500">ID</th>
                    <th scope="col" class="py-3.5 pl-5 pr-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 sm:pl-6">Dispositivo / Origem</th>
                    <th scope="col" class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Tipo</th>
                    <th scope="col" class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Mensagem</th>
                    <th scope="col" class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                    <th scope="col" class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Horário</th>
                    <th scope="col" class="px-4 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500 sm:pr-6">Ações</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                  <tr
                    v-for="alert in paginatedAlerts"
                    :key="alert.id"
                    class="transition-colors hover:bg-emerald-50/40"
                    :class="!alert.is_resolved ? 'bg-rose-50/15' : ''"
                  >
                    <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-slate-600">
                      #{{ alert.id }}
                    </td>

                    <td class="whitespace-nowrap py-4 pl-5 pr-3 sm:pl-6">
                      <div class="flex items-center gap-3">
                        <span
                          class="flex h-9 w-9 items-center justify-center rounded-lg"
                          :class="alert.alert_type === 'HIGH_INFESTATION' ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600'"
                        >
                          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="4" width="16" height="16" rx="3" />
                            <path stroke-linecap="round" d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 15h3M1 9h3M1 15h3" />
                          </svg>
                        </span>
                        <div>
                          <p class="text-sm font-semibold text-slate-900">
                            {{ alert.device ? alert.device.name : `Dispositivo #${alert.device_id}` }}
                          </p>
                          <p class="text-xs font-mono text-slate-500">
                            {{ alert.device?.mac_address || `ID: ${alert.device_id}` }}
                          </p>
                        </div>
                      </div>
                    </td>

                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                      <span
                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset"
                        :class="typeBadgeClasses(alert.alert_type)"
                      >
                        <svg
                          v-if="alert.alert_type === 'HIGH_INFESTATION'"
                          class="h-3.5 w-3.5"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <svg
                          v-else
                          class="h-3.5 w-3.5"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                        >
                          <rect x="2" y="7" width="16" height="10" rx="2" />
                          <path stroke-linecap="round" d="M22 11v2" />
                        </svg>
                        {{ formatAlertType(alert.alert_type) }}
                      </span>
                    </td>

                    <td class="max-w-md px-4 py-4 text-sm text-slate-700">
                      <p class="line-clamp-2 leading-relaxed">{{ formatAlertMessage(alert) }}</p>
                    </td>

                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                      <span
                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset"
                        :class="alert.is_resolved
                          ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
                          : 'bg-rose-50 text-rose-700 ring-rose-600/20'"
                      >
                        <span
                          class="h-1.5 w-1.5 rounded-full bg-current"
                          :class="!alert.is_resolved ? 'animate-pulse' : ''"
                        ></span>
                        {{ alert.is_resolved ? 'Resolvido' : 'Pendente' }}
                      </span>
                    </td>

                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600">
                      <div class="flex flex-col">
                        <span class="font-medium text-slate-800">{{ formatTime(alert.created_at) }}</span>
                        <span class="text-xs text-slate-400">{{ formatDateOnly(alert.created_at) }}</span>
                      </div>
                    </td>

                    <td class="whitespace-nowrap px-4 py-4 text-right text-sm sm:pr-6">
                      <button
                        type="button"
                        :disabled="processingId === alert.id"
                        class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-semibold transition focus:outline-none focus:ring-2 focus:ring-emerald-500 disabled:opacity-50"
                        :class="alert.is_resolved
                          ? 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                          : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
                        :title="alert.is_resolved ? 'Reabrir alerta' : 'Marcar como resolvido'"
                        @click="toggleAlertStatus(alert)"
                      >
                        <svg
                          v-if="!alert.is_resolved"
                          class="h-3.5 w-3.5"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <svg
                          v-else
                          class="h-3.5 w-3.5"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                        </svg>
                        {{ alert.is_resolved ? 'Reabrir' : 'Resolver' }}
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <nav
              v-if="totalPages > 1"
              class="flex flex-col items-center justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:px-6"
              aria-label="Paginação por Dia"
            >
              <p class="text-sm text-slate-500">
                Mostrando alertas de <span class="font-semibold text-slate-700">{{ currentDay?.labelShort }}</span>
                (Página <span class="font-semibold text-slate-700">{{ currentPage }}</span> de <span class="font-semibold text-slate-700">{{ totalPages }} dias</span> •
                <span class="font-semibold text-slate-700">{{ paginatedAlerts.length }}</span> {{ paginatedAlerts.length === 1 ? 'alerta' : 'alertas' }})
              </p>

              <div class="flex flex-wrap items-center justify-center gap-1.5">
                <button
                  type="button"
                  class="inline-flex h-9 items-center gap-1 rounded-lg border border-slate-200 px-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40"
                  :disabled="currentPage === 1"
                  aria-label="Dia mais recente"
                  @click="goToPage(currentPage - 1)"
                >
                  <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                  </svg>
                  <span>Mais recente</span>
                </button>

                <template v-for="(item, index) in visiblePageItems" :key="index">
                  <span v-if="item === '...'" class="inline-flex h-9 w-6 items-center justify-center text-sm text-slate-400">…</span>
                  <button
                    v-else
                    type="button"
                    class="inline-flex h-9 items-center justify-center rounded-lg px-2.5 text-xs font-semibold transition"
                    :class="item.page === currentPage ? 'bg-emerald-600 text-white shadow-sm' : 'border border-slate-200 text-slate-700 hover:bg-slate-100'"
                    :aria-current="item.page === currentPage ? 'page' : undefined"
                    @click="goToPage(item.page)"
                  >
                    {{ item.label }}
                  </button>
                </template>

                <button
                  type="button"
                  class="inline-flex h-9 items-center gap-1 rounded-lg border border-slate-200 px-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40"
                  :disabled="currentPage === totalPages"
                  aria-label="Dia anterior"
                  @click="goToPage(currentPage + 1)"
                >
                  <span>Mais antigo</span>
                  <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                  </svg>
                </button>
              </div>
            </nav>
          </template>

          <div v-else class="px-6 py-16 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
              <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
              </svg>
            </span>
            <h3 class="mt-4 font-bold text-slate-900">
              {{ alerts.length === 0 ? 'Nenhum alerta registrado até o momento' : 'Nenhum alerta encontrado para os filtros aplicados' }}
            </h3>
            <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500">
              {{ alerts.length === 0
                ? 'Quando uma leitura indicar alta infestação de bicudos (≥ 10) ou nível crítico de bateria (≤ 20%), os alertas aparecerão agrupados por dia.'
                : 'Tente alterar os termos da busca ou redefinir os filtros selecionados.'
              }}
            </p>
            <button
              v-if="hasActiveFilters"
              type="button"
              class="mt-5 text-sm font-semibold text-emerald-600 hover:text-emerald-800"
              @click="clearFilters"
            >
              Limpar todos os filtros
            </button>
          </div>
        </section>

      </div>
    </div>
  </Layout>
</template>

<script setup>
import { computed, ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import Layout from '@/Layouts/Layout.vue'

const props = defineProps({
  alerts: {
    type: Array,
    default: () => [],
  },
})

const searchQuery = ref('')
const typeFilter = ref('')
const statusFilter = ref('')
const processingId = ref(null)
const isResolvingAll = ref(false)

const hasActiveFilters = computed(() => {
  return searchQuery.value.trim() !== '' || typeFilter.value !== '' || statusFilter.value !== ''
})

const clearFilters = () => {
  searchQuery.value = ''
  typeFilter.value = ''
  statusFilter.value = ''
}

const normalize = (val) => String(val ?? '').toLowerCase()

const formatAlertMessage = (alert) => {
  const raw = String(alert?.message ?? '').trim()
  if (!raw) return '-'

  const infestationMatch = raw.match(/^Critical infestation detected at (.+?):\s*(\d+)\s*weevils?\.?$/i)
  if (infestationMatch) {
    const [, deviceName, count] = infestationMatch
    return `Infestação crítica detectada em ${deviceName}: ${count} ${Number(count) === 1 ? 'bicudo' : 'bicudos'}.`
  }

  const batteryMatch = raw.match(/^Low battery on (.+?):\s*([\d.,]+)%?\.?$/i)
  if (batteryMatch) {
    const [, deviceName, level] = batteryMatch
    return `Bateria baixa em ${deviceName}: carga restante de ${level}%.`
  }

  return raw
    .replace(/Critical infestation detected at/gi, 'Infestação crítica detectada em')
    .replace(/\bweevils\b/gi, 'bicudos')
    .replace(/\bweevil\b/gi, 'bicudo')
    .replace(/Low battery on/gi, 'Bateria baixa em')
}

const filteredAlerts = computed(() => {
  const query = normalize(searchQuery.value).trim()

  return (props.alerts || []).filter((alert) => {
    const deviceName = alert.device ? alert.device.name : ''
    const macAddress = alert.device ? alert.device.mac_address : ''
    const translatedMessage = formatAlertMessage(alert)

    const matchesQuery = !query ||
      normalize(alert.id).includes(query) ||
      normalize(alert.device_id).includes(query) ||
      normalize(deviceName).includes(query) ||
      normalize(macAddress).includes(query) ||
      normalize(alert.message).includes(query) ||
      normalize(translatedMessage).includes(query)

    const matchesType = !typeFilter.value || alert.alert_type === typeFilter.value

    let matchesStatus = true
    if (statusFilter.value === 'pending') {
      matchesStatus = !alert.is_resolved
    } else if (statusFilter.value === 'resolved') {
      matchesStatus = !!alert.is_resolved
    }

    return matchesQuery && matchesType && matchesStatus
  })
})

const getDateKey = (dateStr) => {
  if (!dateStr) return 'sem-data'
  const match = String(dateStr).match(/^(\d{4})-(\d{2})-(\d{2})/)
  if (match) {
    return `${match[1]}-${match[2]}-${match[3]}`
  }
  try {
    const d = new Date(dateStr)
    if (!isNaN(d.getTime())) {
      const year = d.getFullYear()
      const month = String(d.getMonth() + 1).padStart(2, '0')
      const day = String(d.getDate()).padStart(2, '0')
      return `${year}-${month}-${day}`
    }
  } catch (e) {}
  return String(dateStr).substring(0, 10)
}

const formatDateInfo = (dateKey) => {
  if (!dateKey || dateKey === 'sem-data') {
    return {
      short: 'Sem data',
      chip: 'Sem data',
      full: 'Data não informada',
    }
  }

  const parts = dateKey.split('-')
  if (parts.length === 3) {
    const year = parseInt(parts[0], 10)
    const month = parseInt(parts[1], 10) - 1
    const day = parseInt(parts[2], 10)
    const dateObj = new Date(year, month, day, 12, 0, 0)

    const short = `${String(day).padStart(2, '0')}/${String(month + 1).padStart(2, '0')}/${year}`
    const chip = `${String(day).padStart(2, '0')}/${String(month + 1).padStart(2, '0')}`

    let weekday = ''
    let monthLong = ''
    try {
      weekday = dateObj.toLocaleDateString('pt-BR', { weekday: 'long' })
      monthLong = dateObj.toLocaleDateString('pt-BR', { month: 'long' })
    } catch (e) {
      weekday = ''
      monthLong = ''
    }
    const capitalizedWeekday = weekday ? weekday.charAt(0).toUpperCase() + weekday.slice(1) : ''

    const today = new Date()
    const todayKey = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`

    const yesterday = new Date()
    yesterday.setDate(yesterday.getDate() - 1)
    const yesterdayKey = `${yesterday.getFullYear()}-${String(yesterday.getMonth() + 1).padStart(2, '0')}-${String(yesterday.getDate()).padStart(2, '0')}`

    let prefix = ''
    if (dateKey === todayKey) prefix = 'Hoje - '
    else if (dateKey === yesterdayKey) prefix = 'Ontem - '

    return {
      short,
      chip,
      full: `${prefix}${capitalizedWeekday ? capitalizedWeekday + ', ' : ''}${day} de ${monthLong || (month + 1)} de ${year}`,
    }
  }

  return { short: dateKey, chip: dateKey, full: dateKey }
}

const availableDays = computed(() => {
  const daysMap = new Map()

  for (const alert of filteredAlerts.value) {
    const key = getDateKey(alert.created_at)
    if (!daysMap.has(key)) {
      daysMap.set(key, [])
    }
    daysMap.get(key).push(alert)
  }

  const sortedKeys = Array.from(daysMap.keys()).sort((a, b) => b.localeCompare(a))

  return sortedKeys.map((key) => {
    const items = daysMap.get(key)
    const dateInfo = formatDateInfo(key)
    return {
      key,
      labelShort: dateInfo.short,
      labelChip: dateInfo.chip,
      labelFull: dateInfo.full,
      count: items.length,
      pending: items.filter((a) => !a.is_resolved).length,
      items,
    }
  })
})

const selectedDateKey = ref(null)

watch(
  availableDays,
  (days) => {
    if (!days.length) return
    if (!selectedDateKey.value) {
      selectedDateKey.value = days[0].key
    }
  },
  { immediate: true }
)

const currentDayIndex = computed(() => {
  if (!availableDays.value.length) return 0
  if (!selectedDateKey.value) return 0
  const idx = availableDays.value.findIndex((d) => d.key === selectedDateKey.value)
  return idx !== -1 ? idx : 0
})

const totalPages = computed(() => Math.max(1, availableDays.value.length))

const currentPage = computed({
  get: () => currentDayIndex.value + 1,
  set: (page) => {
    const targetIdx = Math.min(Math.max(1, page), totalPages.value) - 1
    const day = availableDays.value[targetIdx]
    if (day) {
      selectedDateKey.value = day.key
    }
  },
})

const currentDay = computed(() => {
  if (!availableDays.value.length) return null
  return availableDays.value[currentDayIndex.value] || null
})

const paginatedAlerts = computed(() => {
  return currentDay.value ? currentDay.value.items : []
})

const goToPage = (page) => {
  currentPage.value = page
}

const visiblePageItems = computed(() => {
  const total = totalPages.value
  const current = currentPage.value
  const days = availableDays.value

  const makeItem = (p) => ({
    page: p,
    label: days[p - 1]?.labelChip || `Pág ${p}`,
  })

  if (total <= 7) {
    return Array.from({ length: total }, (_, i) => makeItem(i + 1))
  }

  if (current <= 4) {
    return [
      makeItem(1),
      makeItem(2),
      makeItem(3),
      makeItem(4),
      makeItem(5),
      '...',
      makeItem(total),
    ]
  }

  if (current >= total - 3) {
    return [
      makeItem(1),
      '...',
      makeItem(total - 4),
      makeItem(total - 3),
      makeItem(total - 2),
      makeItem(total - 1),
      makeItem(total),
    ]
  }

  return [
    makeItem(1),
    '...',
    makeItem(current - 1),
    makeItem(current),
    makeItem(current + 1),
    '...',
    makeItem(total),
  ]
})

const pendingAlertsCount = computed(() => {
  return (props.alerts || []).filter((a) => !a.is_resolved).length
})

const highInfestationCount = computed(() => {
  return (props.alerts || []).filter((a) => a.alert_type === 'HIGH_INFESTATION').length
})

const formatAlertType = (type) => {
  const map = {
    HIGH_INFESTATION: 'Infestação Crítica',
    LOW_BATTERY: 'Bateria Baixa',
  }
  return map[type] || type || 'Alerta'
}

const typeBadgeClasses = (type) => {
  if (type === 'HIGH_INFESTATION') {
    return 'bg-rose-50 text-rose-700 ring-rose-600/20'
  }
  if (type === 'LOW_BATTERY') {
    return 'bg-amber-50 text-amber-700 ring-amber-600/20'
  }
  return 'bg-slate-100 text-slate-700 ring-slate-500/20'
}

const toggleAlertStatus = (alert) => {
  router.patch(`/alertas/${alert.id}/status`, {}, {
    preserveScroll: true,
    onStart: () => {
      processingId.value = alert.id
    },
    onFinish: () => {
      processingId.value = null
    },
  })
}

const resolveAllAlerts = () => {
  router.post('/alertas/resolver-todos', {}, {
    preserveScroll: true,
    onStart: () => {
      isResolvingAll.value = true
    },
    onFinish: () => {
      isResolvingAll.value = false
    },
  })
}

const formatTime = (dateStr) => {
  if (!dateStr) return '-'
  try {
    const d = new Date(dateStr)
    if (isNaN(d.getTime())) return dateStr
    return d.toLocaleTimeString('pt-BR', {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
    })
  } catch (e) {
    return '-'
  }
}

const formatDateOnly = (dateStr) => {
  if (!dateStr) return ''
  try {
    const d = new Date(dateStr)
    if (isNaN(d.getTime())) return ''
    return d.toLocaleDateString('pt-BR', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
    })
  } catch (e) {
    return ''
  }
}
</script>
