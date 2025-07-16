<img width="1359" height="504" alt="XPlanner" src="https://github.com/user-attachments/assets/2e278b82-c3d5-4bab-9a89-12f296a1bdac" />


# 📅 XPlanner – Sistema de Planejamento e Controle de Atividades

O **XPlanner** é um sistema web de uso pessoal para **planejamento, organização e controle de produtividade**, desenvolvido com foco em simplicidade, eficiência e usabilidade. Ele permite que um único administrador (você!) gerencie usuários, tarefas, relatórios e exportações de forma prática e centralizada.

---

## 🛠 Tecnologias Utilizadas

- **HTML5** + **CSS3**
- **JavaScript**
- **PHP 8**
- **MySQL/MariaDB**
- **Bootstrap 5** (em algumas interfaces)
- **mPDF** (para geração de relatórios em PDF)

---

## 🔒 Funcionalidades Principais

- Autenticação segura com login e senha criptografada (admin)
- Cadastro e gerenciamento de usuários
- Registro, edição e exclusão de atividades
- Filtros por data, tipo, usuário e status
- Visualização de tarefas em formato de lista e cards
- Exportação de dados em **PDF** e **Excel**
- Gráficos de produtividade
- Sistema de feedbacks e notificações
- Interface 100% responsiva e com visual clean

---

## 👨‍💻 Como Rodar Localmente

1. **Clone o repositório**
   ```bash
   git clone https://github.com/seu-usuario/xplanner.git
   cd xplanner

xplanner/
│
├── css/                # Estilos separados ou unificados
├── js/                 # Scripts JS do sistema
├── bd/                 # Arquivo SQL para o banco
├── img/                # Imagens do painel/admin
├── login.php           # Tela de login
├── cadastro.php        # Tela de cadastro de usuários
├── dashboard.php       # Painel administrativo
├── gerenciar.php       # Gestão de tarefas
├── ...                 # Outras páginas
└── conn.php            # Conexão com o banco de dados
