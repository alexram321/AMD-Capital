<script setup lang="ts">
import { ref } from 'vue'
import { RouterView } from 'vue-router'
import AppIcon from '@/components/ui/AppIcon.vue'

const sidebarOpen = ref(true)

const navItems = [
  { name: 'prospectos.index', label: 'Prospectos', icon: 'users' },
]
</script>

<template>
  <div class="shell" :class="{ 'shell--collapsed': !sidebarOpen }">
    <aside class="sidebar">
      <div class="sidebar__brand">
        <div class="sidebar__logo">PJ</div>
        <span class="sidebar__name">AMD Capital</span>
      </div>

      <nav class="sidebar__nav">
        <router-link
          v-for="item in navItems"
          :key="item.name"
          :to="{ name: item.name }"
          class="sidebar__link"
          active-class="sidebar__link--active"
        >
          <AppIcon :name="item.icon" :size="18" class="sidebar__icon" />
          <span class="sidebar__label">{{ item.label }}</span>
        </router-link>
      </nav>

      <button class="sidebar__toggle" @click="sidebarOpen = !sidebarOpen">
        <AppIcon :name="sidebarOpen ? 'chevron-left' : 'chevron-right'" :size="16" />
      </button>
    </aside>

    <div class="main-wrapper">
      <header class="topbar">
        <div class="topbar__left">
          <button class="topbar__menu-btn" @click="sidebarOpen = !sidebarOpen">
            <AppIcon name="bars3" :size="20" />
          </button>
          <span class="topbar__title">Sistema de Prospectos</span>
        </div>
        <div class="topbar__right">
          <div class="topbar__user">
            <AppIcon name="user-circle" :size="18" />
            <span>Administrador</span>
          </div>
        </div>
      </header>

      <main class="content">
        <RouterView />
      </main>
    </div>
  </div>
</template>

<style scoped>
.shell {
  display: grid;
  grid-template-columns: 240px 1fr;
  min-height: 100vh;
  width: 100%;
}
.shell--collapsed {
  grid-template-columns: 60px 1fr;
}

.sidebar {
  background: #0f172a;
  display: flex;
  flex-direction: column;
  position: sticky;
  top: 0;
  height: 100vh;
  overflow: hidden;
  transition: width 0.25s ease;
  z-index: 100;
  border-right: 1px solid rgba(255,255,255,0.05);
}

.sidebar__brand {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1.1rem 1rem;
  border-bottom: 1px solid rgba(255,255,255,0.07);
  flex-shrink: 0;
  min-height: 56px;
}
.sidebar__logo {
  width: 34px;
  height: 34px;
  background: linear-gradient(135deg, #3b82f6, #6366f1);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 0.78rem;
  color: #fff;
  flex-shrink: 0;
  letter-spacing: 0.03em;
}
.sidebar__name {
  font-size: 1rem;
  font-weight: 700;
  color: #fff;
  white-space: nowrap;
  letter-spacing: 0.02em;
}
.shell--collapsed .sidebar__name { display: none; }

.sidebar__nav {
  flex: 1;
  padding: 0.75rem 0.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.15rem;
  overflow-y: auto;
}

.sidebar__link {
  display: flex;
  align-items: center;
  gap: 0.7rem;
  padding: 0.6rem 0.75rem;
  border-radius: 7px;
  color: rgba(255,255,255,0.55);
  transition: background 0.15s, color 0.15s;
  white-space: nowrap;
}
.sidebar__link:hover { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.9); }
.sidebar__link--active { background: rgba(59,130,246,0.18); color: #60a5fa; }
.sidebar__icon { flex-shrink: 0; }
.sidebar__label { font-size: 0.85rem; font-weight: 500; }
.shell--collapsed .sidebar__label { display: none; }

.sidebar__toggle {
  margin: 0.5rem;
  padding: 0.45rem;
  background: rgba(255,255,255,0.05);
  border: none;
  border-radius: 6px;
  color: rgba(255,255,255,0.4);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.15s, color 0.15s;
}
.sidebar__toggle:hover { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.8); }

.main-wrapper {
  display: flex;
  flex-direction: column;
  min-width: 0;
  min-height: 100vh;
  overflow: hidden;
}

.topbar {
  height: 56px;
  background: #fff;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 1.5rem;
  position: sticky;
  top: 0;
  z-index: 99;
  flex-shrink: 0;
}
.topbar__left { display: flex; align-items: center; gap: 0.85rem; }
.topbar__menu-btn {
  background: none;
  border: none;
  cursor: pointer;
  color: #6b7280;
  display: flex;
  align-items: center;
  padding: 0.25rem;
  border-radius: 5px;
  transition: background 0.15s;
}
.topbar__menu-btn:hover { background: #f3f4f6; }
.topbar__title { font-weight: 600; font-size: 0.9rem; color: #374151; }
.topbar__right { display: flex; align-items: center; }
.topbar__user {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.82rem;
  font-weight: 500;
  color: #4b5563;
  padding: 0.3rem 0.75rem;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
}

.content {
  flex: 1;
  padding: 1.75rem 2rem;
  min-width: 0;
}
</style>
