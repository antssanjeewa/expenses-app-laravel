<script setup lang="ts">
import { Head, Link } from "@inertiajs/vue3";
import { dashboard, login, register } from "@/routes";

withDefaults(
  defineProps<{
    canRegister: boolean;
  }>(),
  {
    canRegister: true,
  }
);
</script>

<template>
  <Head title="ExpenseTracker - Smart Expense Management">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </Head>
  <div
    class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 dark:from-slate-900 dark:to-slate-800"
  >
    <!-- Navigation -->
    <nav
      class="fixed top-0 z-50 w-full bg-white/80 backdrop-blur-md dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-700"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center gap-2">
            <div
              class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg"
            >
              <svg
                class="w-6 h-6 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <span
              class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent"
              >ExpenseTracker</span
            >
          </div>
          <div class="flex items-center gap-4">
            <Link
              v-if="$page.props.auth.user"
              :href="dashboard()"
              class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-teal-600 rounded-lg hover:from-emerald-600 hover:to-teal-700 shadow-lg hover:shadow-xl transition-all duration-200"
            >
              Dashboard
            </Link>
            <template v-else>
              <Link
                :href="login()"
                class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors"
              >
                Log in
              </Link>
              <Link
                v-if="canRegister"
                :href="register()"
                class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-teal-600 rounded-lg hover:from-emerald-600 hover:to-teal-700 shadow-lg hover:shadow-xl transition-all duration-200"
              >
                Get Started
              </Link>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
      <div class="max-w-7xl mx-auto">
        <div class="text-center">
          <h1
            class="text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 dark:text-white mb-6"
          >
            Take Control of Your
            <span
              class="bg-gradient-to-r from-emerald-500 to-teal-600 bg-clip-text text-transparent"
              >Finances</span
            >
          </h1>
          <p
            class="text-lg sm:text-xl text-slate-600 dark:text-slate-300 max-w-3xl mx-auto mb-10"
          >
            Track expenses, manage accounts, and gain powerful insights into your spending
            habits. Make smarter financial decisions with our intuitive expense tracking
            platform.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <Link
              v-if="canRegister"
              :href="register()"
              class="px-8 py-4 text-base font-semibold text-white bg-gradient-to-r from-emerald-500 to-teal-600 rounded-xl hover:from-emerald-600 hover:to-teal-700 shadow-xl hover:shadow-2xl transform hover:-translate-y-0.5 transition-all duration-200"
            >
              Start Tracking Free
            </Link>
            <Link
              :href="$page.props.auth.user ? dashboard() : login()"
              class="px-8 py-4 text-base font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl hover:border-emerald-500 dark:hover:border-emerald-500 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
            >
              {{ $page.props.auth.user ? "Go to Dashboard" : "Login to Continue" }}
            </Link>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white dark:bg-slate-800/50">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
          <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-4">
            Everything You Need to Manage Your Money
          </h2>
          <p class="text-lg text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
            Powerful features designed to simplify your financial tracking
          </p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Feature 1 -->
          <div
            class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl hover:bg-gradient-to-br hover:from-emerald-50 hover:to-teal-50 dark:hover:from-slate-700 dark:hover:to-slate-700 transition-all duration-300 hover:shadow-xl hover:-translate-y-1"
          >
            <div
              class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">
              Track Expenses & Income
            </h3>
            <p class="text-slate-600 dark:text-slate-300">
              Easily record and categorize all your transactions. Support for multiple
              currencies and custom categories.
            </p>
          </div>

          <!-- Feature 2 -->
          <div
            class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl hover:bg-gradient-to-br hover:from-blue-50 hover:to-indigo-50 dark:hover:from-slate-700 dark:hover:to-slate-700 transition-all duration-300 hover:shadow-xl hover:-translate-y-1"
          >
            <div
              class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">
              Multiple Accounts
            </h3>
            <p class="text-slate-600 dark:text-slate-300">
              Manage cash, bank accounts, credit cards, and more. Get a complete view of
              your financial landscape.
            </p>
          </div>

          <!-- Feature 3 -->
          <div
            class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl hover:bg-gradient-to-br hover:from-purple-50 hover:to-pink-50 dark:hover:from-slate-700 dark:hover:to-slate-700 transition-all duration-300 hover:shadow-xl hover:-translate-y-1"
          >
            <div
              class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">
              Visual Analytics
            </h3>
            <p class="text-slate-600 dark:text-slate-300">
              Beautiful charts and reports help you understand spending patterns and make
              informed decisions.
            </p>
          </div>

          <!-- Feature 4 -->
          <div
            class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl hover:bg-gradient-to-br hover:from-orange-50 hover:to-amber-50 dark:hover:from-slate-700 dark:hover:to-slate-700 transition-all duration-300 hover:shadow-xl hover:-translate-y-1"
          >
            <div
              class="w-14 h-14 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">
              CSV Import
            </h3>
            <p class="text-slate-600 dark:text-slate-300">
              Quickly import transactions from your bank statements. Save time and ensure
              accurate records.
            </p>
          </div>

          <!-- Feature 5 -->
          <div
            class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl hover:bg-gradient-to-br hover:from-red-50 hover:to-rose-50 dark:hover:from-slate-700 dark:hover:to-slate-700 transition-all duration-300 hover:shadow-xl hover:-translate-y-1"
          >
            <div
              class="w-14 h-14 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">
              Export Reports
            </h3>
            <p class="text-slate-600 dark:text-slate-300">
              Generate professional PDF reports for personal review, tax preparation, or
              business purposes.
            </p>
          </div>

          <!-- Feature 6 -->
          <div
            class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl hover:bg-gradient-to-br hover:from-green-50 hover:to-emerald-50 dark:hover:from-slate-700 dark:hover:to-slate-700 transition-all duration-300 hover:shadow-xl hover:-translate-y-1"
          >
            <div
              class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">
              Secure & Private
            </h3>
            <p class="text-slate-600 dark:text-slate-300">
              Your financial data is encrypted and protected. Only you have access to your
              personal information.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-8">
      <div class="max-w-7xl mx-auto">
        <div
          class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-8 sm:p-12 lg:p-16 shadow-2xl"
        >
          <div class="grid md:grid-cols-3 gap-8 text-center">
            <div>
              <div class="text-4xl sm:text-5xl font-bold text-white mb-2">∞</div>
              <div class="text-emerald-100 text-lg">Transactions</div>
            </div>
            <div>
              <div class="text-4xl sm:text-5xl font-bold text-white mb-2">∞</div>
              <div class="text-emerald-100 text-lg">Accounts</div>
            </div>
            <div>
              <div class="text-4xl sm:text-5xl font-bold text-white mb-2">100%</div>
              <div class="text-emerald-100 text-lg">Free</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white dark:bg-slate-800/50">
      <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-6">
          Ready to Master Your Finances?
        </h2>
        <p class="text-lg text-slate-600 dark:text-slate-300 mb-10">
          Join thousands of users who are already tracking their expenses and making
          smarter financial decisions.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <Link
            v-if="canRegister"
            :href="register()"
            class="px-8 py-4 text-base font-semibold text-white bg-gradient-to-r from-emerald-500 to-teal-600 rounded-xl hover:from-emerald-600 hover:to-teal-700 shadow-xl hover:shadow-2xl transform hover:-translate-y-0.5 transition-all duration-200"
          >
            Create Free Account
          </Link>
          <Link
            :href="login()"
            class="px-8 py-4 text-base font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-700 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-600 transition-all duration-200"
          >
            Sign In
          </Link>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer
      class="py-12 px-4 sm:px-6 lg:px-8 border-t border-slate-200 dark:border-slate-700"
    >
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
          <div class="flex items-center gap-2">
            <div
              class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg flex items-center justify-center"
            >
              <svg
                class="w-5 h-5 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <span class="text-lg font-bold text-slate-700 dark:text-slate-200"
              >ExpenseTracker</span
            >
          </div>
          <div class="text-slate-500 dark:text-slate-400 text-sm">
            © {{ new Date().getFullYear() }} ExpenseTracker. Built with Laravel & Vue.js
          </div>
          <div class="flex gap-6">
            <a
              href="#"
              class="text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors"
            >
              Privacy
            </a>
            <a
              href="#"
              class="text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors"
            >
              Terms
            </a>
            <a
              href="#"
              class="text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors"
            >
              Contact
            </a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<style scoped>
.starting\:opacity-0 {
  opacity: 0;
}
</style>
