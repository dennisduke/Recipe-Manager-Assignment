document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('recipeForm');
    const feedback = document.getElementById('feedbackMessage');
    const recipeNameInput = document.getElementById('recipeName');
    const ingredientsInput = document.getElementById('ingredients');

    // Basic client-side validation and interactivity
    form.addEventListener('submit', function(e) {
        // Form validation using JavaScript
        if (recipeNameInput.value.trim() === '') {
            e.preventDefault(); // Stop submission
            showFeedback('Recipe name cannot be empty!', true);
            recipeNameInput.focus();
            return;
        }

        if (ingredientsInput.value.trim() === '') {
            e.preventDefault(); // Stop submission
            showFeedback('Please provide at least one ingredient.', true);
            ingredientsInput.focus();
            return;
        }

        // Add a visual loading state to the button
        const btn = document.getElementById('submitBtn');
        btn.textContent = 'Saving Recipe...';
        // Note: we don't disable the button completely here otherwise it might not submit in some older browsers, 
        // but we change the text to show interactivity.
    });

    // Interactivity: Highlight input fields on focus
    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.style.borderColor = 'var(--secondary-color)';
            input.style.boxShadow = '0 0 5px rgba(78, 205, 196, 0.5)';
        });
        input.addEventListener('blur', () => {
            input.style.borderColor = '#ccc';
            input.style.boxShadow = 'none';
        });
    });

    function showFeedback(message, isError = false) {
        feedback.textContent = message;
        feedback.classList.remove('hidden');
        if (isError) {
            feedback.classList.add('error');
        } else {
            feedback.classList.remove('error');
        }
    }
});
