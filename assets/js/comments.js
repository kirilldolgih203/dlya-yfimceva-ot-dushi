document.addEventListener('DOMContentLoaded', function() {
    // Обработка формы комментария
    const commentForm = document.getElementById('comment-form');
    const commentsList = document.getElementById('comments-list');
    
    if (commentForm) {
        commentForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('ajax/add-comment.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Добавляем комментарий в список
                    const commentHtml = `
                        <div class="comment" id="comment-${data.comment.id}" data-comment-id="${data.comment.id}">
                            <div class="comment-header">
                                <span class="comment-author">${data.comment.username}</span>
                                <span class="comment-date">${data.comment.date}</span>
                            </div>
                            <div class="comment-content">
                                ${data.comment.content.replace(/\n/g, '<br>')}
                            </div>
                            <div class="comment-actions">
                                <button class="like-btn like-comment" data-type="comment" data-id="${data.comment.id}">
                                    <span class="like-icon">🤍</span>
                                    <span class="likes-count">0</span>
                                </button>
                            </div>
                        </div>
                    `;
                    
                    commentsList.insertAdjacentHTML('afterbegin', commentHtml);
                    commentForm.reset();
                    
                    // Обновляем счетчик комментариев
                    const commentsCount = document.querySelector('.comments-count');
                    if (commentsCount) {
                        const currentCount = parseInt(commentsCount.textContent.match(/\d+/)[0]) || 0;
                        commentsCount.textContent = `(${currentCount + 1})`;
                    }
                } else {
                    alert(data.error || 'Ошибка при добавлении комментария');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Ошибка при отправке комментария');
            }
        });
    }
    
    // Обработка лайков (для постов и комментариев)
    document.addEventListener('click', async function(e) {
        const likeBtn = e.target.closest('.like-btn');
        if (!likeBtn) return;
        
        // Проверяем авторизацию
        if (likeBtn.disabled) {
            alert('Чтобы ставить лайки, необходимо войти в систему');
            return;
        }
        
        const type = likeBtn.dataset.type;
        const itemId = likeBtn.dataset.id;
        const likesSpan = likeBtn.querySelector('.likes-count');
        const likeIcon = likeBtn.querySelector('.like-icon');
        
        // Блокируем кнопку на время запроса
        likeBtn.disabled = true;
        
        try {
            const response = await fetch('like.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `type=${type}&item_id=${itemId}`
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Обновляем количество лайков
                likesSpan.textContent = data.likes;
                
                // Обновляем иконку
                if (likeIcon) {
                    likeIcon.textContent = data.liked ? '❤️' : '🤍';
                }
                
                // Добавляем/убираем класс для активного состояния
                if (data.liked) {
                    likeBtn.classList.add('liked');
                } else {
                    likeBtn.classList.remove('liked');
                }
            } else {
                alert(data.error || 'Ошибка при обработке лайка');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Ошибка при отправке запроса');
        } finally {
            // Разблокируем кнопку
            likeBtn.disabled = false;
        }
    });
});