import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useErrorStore = defineStore('error', () => {

    const message = ref('')
    const validationErrors = ref({})
    const successMessage = ref('')

    function setError(message) {
        this.message = message
    }

    function setValidationErrors(errors) {
        this.validationErrors = errors
    }

    function setSuccess(successMessageValue) {
        successMessage.value = successMessageValue
    }

    function clearError() {
        message.value = ''
        validationErrors.value = {}
    }

    function clearSuccess() {
        successMessage.value = ''
    }
    
    function clearAll() {
        message.value = ''
        validationErrors.value = {}
        successMessage.value = ''
    }

    return {
        message,
        validationErrors,
        successMessage,
        setError,
        setValidationErrors,
        setSuccess,
        clearError,
        clearSuccess,
        clearAll
    }
})