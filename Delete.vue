<template>

  <div class="app">

    <div v-if="successMessage">{{successMessage}}</div>
    <div v-if="errorMessage">{{errorMessage}}</div>

    <div v-for="task in tasks" :key="task.task_id">
      <h3>{{ task.title }}</h3>
      <button @click="deleteTask(task.task_id)">
        Удалить
      </button>

      <div>

        <p>{{task.author}}</p>
        <p>{{task.comp_date}}</p>
        <p>{{task.created}}</p>

      </div>
    </div>

  </div>

</template>
<script>

export default {
  name: 'App',

  data() {
    return {
      tasks: [],
      successMessage: '',
      errorMessage: '',
      apiUrl: 'http://localhost/my-project3/public/api/tasks'  // ✅ Исправлено
    };
  },

  mounted() {
    this.loadTasks();
  },

  methods: {
    async loadTasks() {
      this.errorMessage = '';  // ✅ Исправлено (не ErrorsMessage)

      try {
        const response = await fetch(this.apiUrl);  // ✅ Добавлен await!
        const data = await response.json();

        if (response.ok) {
          this.tasks = data.data || [];
        } else {
          this.errorMessage = data.message || 'Ошибка загрузки задач';
        }
      } catch (error) {
        this.errorMessage = 'Ошибка загрузки (проверьте подключение)';
      }
    },

    async deleteTask(id) {
      if (!confirm('Удалить эту задачу?')) {
        return;
      }

      try {
        const response = await fetch(`${this.apiUrl}/${id}`, {
          method: 'DELETE',
          headers: {
            'Accept': 'application/json'
          }
        });

        const data = await response.json();  // ✅ Читаем ответ

        if (response.ok) {
          this.successMessage = 'Задача удалена';
          // Удаляем из локального массива
          this.tasks = this.tasks.filter(task => task.task_id !== id);
        } else {
          this.errorMessage = data.message || 'Ошибка удаления';
        }
      } catch (error) {
        this.errorMessage = 'Ошибка соединения';
      }
    }
  }
}

</script>