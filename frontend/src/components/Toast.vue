<template>
  <Teleport to="body">
    <transition name="toast" @enter="onEnter" @leave="onLeave">
      <div v-if="isVisible" class="toast" :class="`toast-${type}`">
        <div class="toast-content">
          <div class="toast-icon">
            <span v-if="type === 'error'">❌</span>
            <span v-else-if="type === 'success'">✅</span>
            <span v-else-if="type === 'warning'">⚠️</span>
            <span v-else>ℹ️</span>
          </div>
          <div class="toast-message">
            <p class="toast-title">{{ title }}</p>
            <p v-if="message" class="toast-description">{{ message }}</p>
          </div>
          <button @click="close" class="toast-close">✕</button>
        </div>
        <div class="toast-progress"></div>
      </div>
    </transition>
  </Teleport>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'

interface ToastProps {
  message: string | null
  type?: 'error' | 'success' | 'warning' | 'info'
  title?: string
  duration?: number
}

const props = withDefaults(defineProps<ToastProps>(), {
  type: 'info',
  title: 'Notification',
  duration: 5000,
})

const emit = defineEmits<{
  close: []
}>()

const isVisible = ref(false)
let timeout: ReturnType<typeof setTimeout> | null = null

watch(
  () => props.message,
  (newMessage) => {
    if (newMessage) {
      isVisible.value = true
      if (timeout) clearTimeout(timeout)
      timeout = setTimeout(() => {
        close()
      }, props.duration)
    }
  }
)

const close = () => {
  isVisible.value = false
  if (timeout) clearTimeout(timeout)
  emit('close')
}

const onEnter = (el: Element) => {
  const element = el as HTMLElement
  element.style.opacity = '0'
  element.style.transform = 'translateX(400px)'
  setTimeout(() => {
    element.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)'
    element.style.opacity = '1'
    element.style.transform = 'translateX(0)'
  }, 10)
}

const onLeave = (el: Element) => {
  const element = el as HTMLElement
  element.style.opacity = '0'
  element.style.transform = 'translateX(400px)'
}
</script>

<style scoped>
.toast {
  position: fixed;
  bottom: 20px;
  right: 20px;
  min-width: 360px;
  max-width: 500px;
  border-radius: 0.75rem;
  box-shadow:
    0 20px 25px -5px rgba(0, 0, 0, 0.1),
    0 10px 10px -5px rgba(0, 0, 0, 0.04);
  overflow: hidden;
  z-index: 9999;
  animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(400px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.toast-error {
  background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
  border: 1px solid #fca5a5;
}

.toast-success {
  background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
  border: 1px solid #86efac;
}

.toast-warning {
  background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
  border: 1px solid #fcd34d;
}

.toast-info {
  background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
  border: 1px solid #93c5fd;
}

.toast-content {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px;
}

.toast-icon {
  flex-shrink: 0;
  font-size: 1.5rem;
  line-height: 1;
}

.toast-message {
  flex: 1;
  min-width: 0;
}

.toast-title {
  margin: 0 0 4px 0;
  font-weight: 600;
  font-size: 0.95rem;
}

.toast-error .toast-title {
  color: #991b1b;
}

.toast-success .toast-title {
  color: #15803d;
}

.toast-warning .toast-title {
  color: #92400e;
}

.toast-info .toast-title {
  color: #0c4a6e;
}

.toast-description {
  margin: 0;
  font-size: 0.875rem;
  line-height: 1.5;
  word-break: break-word;
}

.toast-error .toast-description {
  color: #7f1d1d;
}

.toast-success .toast-description {
  color: #166534;
}

.toast-warning .toast-description {
  color: #78350f;
}

.toast-info .toast-description {
  color: #164e63;
}

.toast-close {
  flex-shrink: 0;
  background: none;
  border: none;
  font-size: 1.25rem;
  cursor: pointer;
  color: inherit;
  padding: 0;
  width: 24px;
  height: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0.7;
  transition: opacity 0.2s;
}

.toast-close:hover {
  opacity: 1;
}

.toast-error .toast-close {
  color: #7f1d1d;
}

.toast-success .toast-close {
  color: #166534;
}

.toast-warning .toast-close {
  color: #78350f;
}

.toast-info .toast-close {
  color: #164e63;
}

.toast-progress {
  position: absolute;
  bottom: 0;
  left: 0;
  height: 3px;
  animation: progress 5s linear forwards;
}

.toast-error .toast-progress {
  background: #dc2626;
}

.toast-success .toast-progress {
  background: #16a34a;
}

.toast-warning .toast-progress {
  background: #ea8817;
}

.toast-info .toast-progress {
  background: #0284c7;
}

@keyframes progress {
  from {
    width: 100%;
  }
  to {
    width: 0%;
  }
}

@media (max-width: 480px) {
  .toast {
    min-width: 280px;
    bottom: 16px;
    right: 16px;
    left: 16px;
  }
}
</style>
