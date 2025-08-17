<template>
  <div class="flex flex-col h-screen">
    <!-- Chat Area -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
      <div
        v-for="(msg, index) in messages"
        :key="index"
        :class="msg.sender === 'me' ? 'flex justify-end' : 'flex justify-start'"
      >
        <div
          :class="msg.sender === 'me'
            ? 'bg-indigo-500 text-white'
            : 'bg-gray-200 text-gray-900'
          "
          class="px-4 py-2 rounded-xl max-w-xs text-sm"
        >
          {{ msg.text }}
        </div>
      </div>
    </div>

    <!-- Input -->
    <div class="p-4 border-t bg-white">
      <div class="flex items-center gap-2">
        <input
          type="text"
          placeholder="Type a message..."
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-indigo-300"
          v-model="newMessage"
          @keyup.enter="sendMessage"
        />
        <button
          class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg transition"
          @click="sendMessage"
        >
          Send
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import {onMounted, ref } from 'vue';
import axios from 'axios';
import Echo from 'laravel-echo';



const props = defineProps({
     friend: {
      type: Object,
      required: true,
     },
     currentUser: {
      type: Object,
      required: true,
     },
})

// Reactive message input
const newMessage = ref('')
 
// List of chat messages
const messages = ref([
 
])


onMounted(() => {
  axios.get(`/message/${props.friend.id}`)
    .then((response) => {
     messages.value = response.data.map(msg => ({
        sender: msg.sender_id === props.currentUser.id ? 'me' : 'other',
        text: msg.text
      }))
      console.log(response.data)
    })
    .catch((error) => {
      console.error('Error fetching messages:', error)
    });
 
    window.Echo.private(`chat.${props.currentUser.id}`)
        .listen('MessageSentEvent', (response) => {
            messages.value.push({
                sender: response.sender_id === props.currentUser.id ? 'me' : 'other',
                text: response.text
            });
        });
});


// Method to send a message
function sendMessage() {
  if (newMessage.value.trim() === '') return

  axios.post(`/message/${props.friend.id}`, {
    message: newMessage.value,
  }).then((response) => {
    const msg = response.data;
    messages.value.push({
      sender: msg.sender_id === props.currentUser.id ? 'me' : 'other',
      text: msg.text
    });
    // Clear input
    newMessage.value = ''
  });

    
}
  // Add user's message
 // messages.value.push({ sender: 'me', text: newMessage.value })

  // Clear input
 // newMessage.value = ''

  // Simulate reply from other user after 1 second
 /* setTimeout(() => {
    messages.value.push({ sender: 'other', text: 'Thanks for reaching out!' })
  }, 1000)
}*/





</script>

<style scoped>
/* Optional: style scrollbars for chat area */
.flex-1::-webkit-scrollbar {
  width: 6px;
}
.flex-1::-webkit-scrollbar-thumb {
  background-color: #cbd5e1;
  border-radius: 10px;
}
</style>
