<template>
  <div id="app">

    <h1>CPJ Cobrança</h1>
    <div class="top-bar">

      <input
        type="text"
        v-model="search"
        @keyup.enter="executarBusca"
        placeholder="Pesquisar..."
      />
      
      <button @click="executarBusca" class="btn-search">
        Pesquisar
      </button>

      <input
        type="file"
        @change="handleFile"
      />

      <button @click="uploadCSV">
        Importar CSV
      </button>

    </div>

    <br><br>

    <table border="1" cellpadding="10">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>CPF</th>
          <th>Email</th>
          <th>Telefone</th>
          <th>Valor</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="registro in registrosFiltrados" :key="registro.id">
          <td>{{ registro.id }}</td>
          <td>{{ registro.nome }}</td>
          <td>{{ registro.cpf }}</td>
          <td>{{ registro.email }}</td>
          <td>{{ registro.telefone }}</td>
          <td>R$ {{ formatMoney(registro.valor) }}</td>
          <td class="actions">
            <button @click="editRegistro(registro)">Editar</button>
            <button @click="deleteRegistro(registro.id)">Excluir</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="formEdit.id" class="form-edit">
      <h2>Editar Registro</h2>

      <div class="form-grid">
        <input v-model="formEdit.nome" placeholder="Nome" />

        <input 
          v-model="formEdit.cpf" 
          @input="maskCPF" 
          maxlength="14" 
          placeholder="CPF (000.000.000-00)" 
        />
        
        <input 
          v-model="formEdit.email" 
          @input="maskEmail" 
          placeholder="Email" 
        />
        
        <input 
          v-model="formEdit.telefone" 
          @input="maskTelefone" 
          maxlength="15" 
          placeholder="Telefone (00) 00000-0000" 
        />
        
        <input v-model="formEdit.endereco" placeholder="Endereço" />
        
        <input 
          v-model="formEdit.valor" 
          @input="maskValor" 
          placeholder="Valor (R$ 0,00)" 
        />
      </div>

      <div class="form-actions">
        <button @click="saveEdit" class="btn-save">
          Salvar
        </button>
      </div>

      <hr><br>
    </div>

  </div>
</template>

<script>
import axios from 'axios'

const api = axios.create({
  baseURL: 'http://localhost:8000/api'
})

export default {
  name: 'App',
  data() {
    return {
      registros: [],
      file: null,
      search: '',
      termoBusca: '',
      formEdit: {
        id: null,
        nome: '',
        cpf: '',
        email: '',
        telefone: '',
        endereco: '',
        valor: ''
      }
    }
  },
  mounted() {
    this.loadRegistros()
  },
  computed: {
    registrosFiltrados() {
      if (!this.termoBusca) return this.registros

      const termo = this.termoBusca.toLowerCase()
      return this.registros.filter(registro => {
        return (
          (registro.nome && registro.nome.toLowerCase().includes(termo)) ||
          (registro.cpf && registro.cpf.includes(termo)) ||
          (registro.email && registro.email.toLowerCase().includes(termo))
        )
      })
    }
  },
  methods: {
    executarBusca() {
      this.termoBusca = this.search
    },

    maskTelefone() {
      let v = this.formEdit.telefone.replace(/\D/g, '')
      if (v.length > 11) v = v.slice(0, 11)
      
      if (v.length > 6) {
        this.formEdit.telefone = `(${v.slice(0, 2)}) ${v.slice(2, 7)}-${v.slice(7)}`
      } else if (v.length > 2) {
        this.formEdit.telefone = `(${v.slice(0, 2)}) ${v.slice(2)}`
      } else if (v.length > 0) {
        this.formEdit.telefone = `(${v}`
      } else {
        this.formEdit.telefone = ''
      }
    },
    maskCPF() {
      let v = this.formEdit.cpf.replace(/\D/g, '')
      if (v.length > 11) v = v.slice(0, 11)

      if (v.length > 9) {
        this.formEdit.cpf = `${v.slice(0, 3)}.${v.slice(3, 6)}.${v.slice(6, 9)}-${v.slice(9)}`
      } else if (v.length > 6) {
        this.formEdit.cpf = `${v.slice(0, 3)}.${v.slice(3, 6)}.${v.slice(6)}`
      } else if (v.length > 3) {
        this.formEdit.cpf = `${v.slice(0, 3)}.${v.slice(3)}`
      } else {
        this.formEdit.cpf = v
      }
    },

    maskEmail() {
      this.formEdit.email = this.formEdit.email.trim().toLowerCase()
    },

    maskValor() {
      let v = this.formEdit.valor.toString().replace(/\D/g, '')
      if (!v) {
        this.formEdit.valor = ''
        return
      }
      v = (Number(v) / 100).toFixed(2).replace('.', ',')
      v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
      this.formEdit.valor = 'R$ ' + v
    },

    handleFile(event) {
      this.file = event.target.files[0]
    },

    async saveEdit() {
      try {
        const dadosParaSalvar = { ...this.formEdit }
        
        if (dadosParaSalvar.valor) {
          dadosParaSalvar.valor = dadosParaSalvar.valor
            .toString()
            .replace('R$ ', '')
            .replace(/\./g, '')
            .replace(',', '.')
        }

        if (dadosParaSalvar.cpf) {
          dadosParaSalvar.cpf = dadosParaSalvar.cpf.toString().replace(/\D/g, '')
        }

        if (dadosParaSalvar.telefone) {
          dadosParaSalvar.telefone = dadosParaSalvar.telefone.toString().replace(/\D/g, '')
        }

        const response = await api.post('/registros/update.php', dadosParaSalvar)

        if (response.data && response.data.success) {
          alert('Registro atualizado com sucesso!')
          
          this.formEdit = { id: null, nome: '', cpf: '', email: '', telefone: '', endereco: '', valor: '' }
          
          this.loadRegistros()
        } else {
          alert('Erro ao atualizar: ' + (response.data.message || 'Erro na execução da Query.'))
        }

      } catch(error) {
        console.error("Erro na requisição:", error)
        alert('Erro de comunicação com o servidor.')
      }
    },

    
    editRegistro(registro) {
      this.formEdit = { ...registro }
      
      if (this.formEdit.valor) {
        this.formEdit.valor = Number(this.formEdit.valor).toFixed(2).replace('.', ',')
        this.maskValor()
      }

      if (this.formEdit.cpf) {
        this.maskCPF()
      }

      if (this.formEdit.telefone) {
        this.maskTelefone()
      }
    },

    async uploadCSV() {
      if(!this.file) {
        alert('Selecione um arquivo')
        return
      }
      const formData = new FormData()
      formData.append('file', this.file)

      try {
        const response = await api.post('/registros/import.php', formData)
        if (response.data.success) {
          alert(response.data.message)
          this.loadRegistros()
        } else {
          alert('Erro na importação: ' + response.data.message)
        }
      } catch(error) {
        console.error(error)
        alert('Erro ao importar CSV')
      }
    },

    async loadRegistros() {
      try {
        const response = await api.get('/registros/list.php')
        this.registros = response.data
      } catch(error) {
        console.error(error)
      }
    },

    async deleteRegistro(id) {
      if(!confirm('Deseja realmente excluir?')) return

      try {
        const response = await api.delete(`/registros/delete.php?id=${id}`)
        if (response.data.success) {
          alert('Registro excluído com sucesso')
          this.loadRegistros()
        } else {
          alert('Erro ao excluir')
        }
      } catch(error) {
        console.error(error)
      }
    },

    formatMoney(value) {
      return Number(value).toLocaleString('pt-BR', { minimumFractionDigits: 2 })
    }
  }
}

</script>
<style>

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {

  font-family: Arial, Helvetica, sans-serif;
  background: #f4f6f9;
  color: #333;

}

#app {

  max-width: 1200px;
  margin: 40px auto;
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);

}

h1 {

  margin-bottom: 20px;
  color: #2c3e50;

}

h2 {

  margin-bottom: 15px;
  color: #34495e;

}

input {

  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  margin-right: 10px;
  margin-bottom: 10px;
  min-width: 200px;

}

button {

  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  background: #3498db;
  color: white;
  transition: 0.2s;

}

button:hover {

  opacity: 0.9;

}

table {

  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  background: white;

}

thead {

  background: #3498db;
  color: white;

}

th,
td {

  padding: 14px;
  text-align: left;
  border-bottom: 1px solid #eee;

}

tr:hover {

  background: #f9f9f9;

}

.actions {

  display: flex;
  gap: 10px;

}

.actions button:last-child {

  background: #e74c3c;

}

.form-edit {

  background: #f8f9fa;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 20px;

}

.top-bar {

  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 20px;

}

@media(max-width: 768px) {

  #app {

    margin: 10px;
    padding: 20px;

  }

  table {

    display: block;
    overflow-x: auto;

  }

  input {

    width: 100%;

  }

}
.btn-search {
  background: #2ecc71;
}

.form-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 15px;
}

.form-grid input {
  flex: 1 1 200px; 
  margin-bottom: 0px;
}

.form-actions {
  display: flex;
  justify-content: flex-end; 
  margin-top: 15px;
}

.btn-save {
  background: #27ae60;
  padding: 12px 24px;
  font-weight: bold;
}

</style>