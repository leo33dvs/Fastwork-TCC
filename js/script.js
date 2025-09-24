document.addEventListener("DOMContentLoaded", () => {
  console.log("Site carregado com sucesso!");
  
  // Inicializar todas as funcionalidades
  initPhotoPreview();
  initEditButtons();
  initFormValidations();
  initCPFMasks();
});

// ===== FUNÇÃO DE PREVIEW DE FOTO =====
function initPhotoPreview() {
  const fotoInput = document.getElementById('foto');
  if (fotoInput) {
    fotoInput.addEventListener('change', function(e) {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          const previewFoto = document.getElementById('previewFoto');
          if (previewFoto) {
            previewFoto.src = e.target.result;
          }
        }
        reader.readAsDataURL(file);
      }
    });
  }
}

// ===== FUNÇÃO DE BOTÕES DE EDIÇÃO =====
function initEditButtons() {
  const editButtons = document.querySelectorAll('.edit-btn');
  
  editButtons.forEach(button => {
    button.addEventListener('click', function() {
      const cardBody = this.closest('.card-body');
      const textElement = cardBody.querySelector('.card-text');
      const textarea = cardBody.querySelector('textarea');
      const saveButton = cardBody.querySelector('.btn-outline-primary');
      
      if (textElement.style.display === 'none') {
        textElement.style.display = 'block';
        textarea.classList.add('d-none');
        saveButton.classList.add('d-none');
        this.innerHTML = '<i class="fas fa-edit"></i> Editar';
      } else {
        textElement.style.display = 'none';
        textarea.classList.remove('d-none');
        saveButton.classList.remove('d-none');
        this.innerHTML = '<i class="fas fa-times"></i> Cancelar';
      }
    });
  });
}

// ===== FUNÇÕES DE VALIDAÇÃO DE FORMULÁRIOS =====
function initFormValidations() {
  // Validação de formulário de freelancer
  const freelancerForm = document.querySelector('form[action*="cadastro_freelancer"]');
  if (freelancerForm) {
    freelancerForm.addEventListener("submit", function(e) {
      const senha = document.querySelector('input[name="senha"]').value;
      const inputCPF = document.querySelector("input[name='cpf']");
      
      // Remove máscara do cpf antes de enviar 
      inputCPF.value = inputCPF.value.replace(/\D/g, "");

      // Valida senha 
      if (senha.length < 6) {
        alert("A senha deve ter no mínimo 6 caracteres.");
        e.preventDefault();
        return;
      }
      
      // Valida cpf
      if (!validarCPF(inputCPF.value)) {
        alert("CPF inválido");
        e.preventDefault();
        return;
      }
    });
  }

  // Validação de formulário de empresa
  const empresaForm = document.querySelector('form[action*="cadastro_empresa"]');
  if (empresaForm) {
    empresaForm.addEventListener("submit", function(e) {
      const senha = document.querySelector('input[name="senha"]').value;
      if (senha.length < 6) {
        alert("A senha deve ter no mínimo 6 caracteres.");
        e.preventDefault();
      }
    });
  }
}

// ===== FUNÇÕES DE MÁSCARA E VALIDAÇÃO DE CPF =====
function initCPFMasks() {
  const cpfInputs = document.querySelectorAll('input[name="cpf"]');
  
  cpfInputs.forEach(input => {
    input.addEventListener('input', function() {
      aplicarMascaraCPF(this);
    });
  });
}

// Máscara para CPF
function aplicarMascaraCPF(input) {
  let value = input.value.replace(/\D/g, ''); // Remove tudo que não for número
  value = value.replace(/(\d{3})(\d)/, '$1.$2');
  value = value.replace(/(\d{3})(\d)/, '$1.$2');
  value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
  input.value = value;
}

// Função para validar CPF
function validarCPF(cpf) {
  cpf = cpf.replace(/[^\d]+/g, '');
  if (cpf === '' || cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;

  let soma = 0, resto;

  for (let i = 1; i <= 9; i++) soma += parseInt(cpf[i - 1]) * (11 - i);
  resto = (soma * 10) % 11;
  if (resto === 10 || resto === 11) resto = 0;
  if (resto !== parseInt(cpf[9])) return false;

  soma = 0;
  for (let i = 1; i <= 10; i++) soma += parseInt(cpf[i - 1]) * (12 - i);
  resto = (soma * 10) % 11;
  if (resto === 10 || resto === 11) resto = 0;
  if (resto !== parseInt(cpf[10])) return false;

  return true;
}

// Validação ao enviar o formulário
function validarFormulario(event) {
  const cpfInput = document.getElementById("cpf");
  if (cpfInput) {
    const cpf = cpfInput.value;

    if (!validarCPF(cpf)) {
      alert("CPF inválido! Por favor, verifique.");
      cpfInput.focus();
      event.preventDefault(); // Impede o envio do formulário
    }
  }
}

