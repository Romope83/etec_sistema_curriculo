Resumo do Projeto: Sistema de Currículos (Enlatados Juarez)
🎯 Objetivo
Desenvolver a Camada View (Interface) de um sistema de gestão de currículos, aplicando o padrão de arquitetura MVC (Model-View-Controller) e os conceitos de PHP Orientado a Objetos.  

🏗️ Arquitetura e Tecnologias
Linguagem: PHP.  

Padrão de Projeto: MVC (foco atual na separação da lógica de apresentação).  

Framework CSS: W3CSS (para design responsivo e padronizado).  

Ícones: Font-Awesome 4.7.  

Servidor Local: Apache (via XAMPP).  

📂 Estrutura de Pastas (Fidelidade ao PDF)
Conforme as instruções da página 12, o projeto organiza-se em:

/View: Interfaces principais de interação (Login, Cadastro, Painel Principal).  

/Model: No estágio atual, armazena as interfaces secundárias de feedback (mensagens de sucesso/erro).  

/Img: Armazenamento de ativos visuais e logotipos.  

🖥️ Funcionalidades da Interface
Interface de Login: Acesso via CPF e senha.  

Primeiro Acesso: Cadastro inicial de novos usuários.  

Página Principal: Painel centralizado com navegação via Sidebar (#) para as seções:  

Dados Pessoais: Atualização de perfil.  

Formação Acadêmica: Inserção e listagem de escolaridade.  

Experiência Profissional: Histórico de atuação no mercado.  

Outras Formações: Seção personalizada para cursos extracurriculares e idiomas.  

Feedback Visual: Telas de confirmação para operações de inclusão, exclusão e atualização.  

🛠️ Status Atual
O projeto encontra-se na fase de homologação da interface. Os formulários já possuem a estrutura técnica necessária (inputs nomeados e botões), aguardando a próxima agenda para a implementação da lógica de controle (Controller) e persistência de dados (Model/DB).