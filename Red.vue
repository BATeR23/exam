<template>
  <div id="app">

    <h1>Список задач</h1>
    <form @submit.prevent="submitForm">

      <label>Название задачи</label>
      <input v-model="form.title" type = 'text' :class=" {'error': errors.title}">
      <div v-if="errors.title">{{errors.title}}</div><br>

      <label>Дата выполнения</label>
      <input v-model="form.comp_date" type = 'text' :class=" {'error': errors.comp_date}">
      <div v-if="errors.comp_date">{{errors.comp_date}}</div>

      <label>Автор</label>
      <input v-model="form.author" type = 'text' :class=" {'error': errors.author}">
      <div v-if="errors.author">{{errors.author}}</div>

      <div>
        <button type="submit">Сохранить</button>
      </div>
    </form>

    <h2>Все задачи</h2>

    <div v-for = "task in tasks" :key = "task.task_id">
      <h2>{{task.title}}</h2>
      <button
          @click = "startEdit(task)"
      >
        Редактировать
      </button>

      <p>Автор{{task.author}}</p>
      <p>Дата выпонения{{task.comp_date}}</p>
      <p>Создана{{task.created}}</p>
    </div>
  </div>
</template>
<script>

export default {
  name: 'App',

  data(){
    return{
      tasks: [],
      editId: null,
      successMessage: '',
      errorMessage: '',
      apiUrl: 'http://localhost/my-project3/public/api/tasks',

      form:{
        title: '',
        comp_date:'' ,
        author: ''
      },
      errors:{
        title: '',
        comp_date:'' ,
        author: ''
      },
    };
  },

  mounted() {
    this.loadTasks();
  },

  methods: {

    async loadTasks(){

      this.errorMessage = '';
      try{
        const response = await fetch(this.apiUrl);
        const data = await response.json();
        if (response.ok){
          this.tasks = data.data;
        }

      }catch (error){
        this.errorMessage = 'Ошибка сервера'
      }

    },

    startEdit(task) {
      this.form.title = task.title;
      this.form.comp_date = task.comp_date;
      this.form.author = task.author;
      this.editId = task.task_id;
    },

    async submitForm(){

      if (!this.editId) {
        this.errorMessage = 'Сначала выберите задачу для редактирования';
        return;
      }

      this.successMessage = '';
      this.errorMessage = '';
      try{
        const response = await fetch(`${this.apiUrl}/${this.editId}`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            title: this.form.title,
            comp_date: this.form.comp_date,
            author: this.form.author
          })

        });
        const request = await response.json();
        if (response.ok){
          this.successMessage = 'Данные добавлены'
          this.loadTasks()
        }else {
          this.showErrors(request)
        }
      }catch (error){
        this.errorMessage = 'Ошибкааа'
      }

    },

    showErrors(data){
      if (data.errors.title){
        this.errors.title = data.errors.title;
      }
      if (data.errors.comp_date){
        this.errors.comp_date = data.errors.comp_date;
      }
      if (data.errors.author){
        this.errors.author = data.errors.author;
      }
      if (data.message){
        this.errorMessage = data.message;
      }
    }

  }
}

</script>