<template>

  <div id="App">
    <form @submit.prevent="submitForm">

      <label>Название задачи</label>
      <input type="text" v-model="form.title" placeholder="Ввежите название задачи">
      <div v-if="errors.title">{{errors.title}} </div>

      <label>Дата выполнения</label>
      <input type="date" v-model="form.comp_date" placeholder="Ввежите название задачи">
      <div v-if="errors.comp_date">{{errors.comp_date}} </div>

      <label>Автор задачи</label>
      <input type="text" v-model="form.author" placeholder="Ввежите название задачи">
      <div v-if="errors.author">{{errors.author}} </div>

      <button type="submit">
        Добавить задачу
      </button>

    </form>

    <div v-if="successMessage">
      {{successMessage}}
    </div>

    <div v-if="errorMessage">
      {{errorMessage}}
    </div>


  </div>
</template>
<script>

export default {
  name: 'App',

  data() {
    return {
      form: {
        title: '',
        comp_date: '',
        author: ''
      },

      errors: {
        title: '',
        comp_date: '',
        author: ''
      },

      successMessage: '',
      errorMessage: '',
      apiUrl: 'http://localhost/my-project3/public/api/tasks'
    };
  },

  methods:{
    formatDate(date) {
      if (!date) return '';
      const d = new Date(date);
      const day = d.getDate().toString().padStart(2, '0');
      const month = (d.getMonth() + 1).toString().padStart(2, '0');
      const year = d.getFullYear();
      return `${day}.${month}.${year}`;
    },

    async submitForm(){
      this.successMessage = '';
      this.errorMessage = '';

      const response = await fetch(this.apiUrl,{
        method: 'POST',
        headers:{
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify({
              title: this.form.title,
              comp_date: this.formatDate(this.form.comp_date),
              author: this.form.author
            }
        )
      });
      const data = await response.json();
      if (response.ok){
        this.successMessage = 'ok';

      }
      else {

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

}


</script>