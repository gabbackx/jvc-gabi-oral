import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import type { Post } from '../types'
import * as api from '../api/posts'

export const usePostStore = defineStore('posts', () => {
  const posts = ref<Post[]>([])
  const currentPost = ref<Post | null>(null)
  const selectedCategory = ref<string>('all')
  const loading = ref(false)

  const filteredPosts = computed(() =>
    selectedCategory.value === 'all'
      ? posts.value
      : posts.value.filter(p => p.category === selectedCategory.value)
  )

  async function fetchPosts() {
    loading.value = true
    try {
      posts.value = await api.getPosts(selectedCategory.value)
    } finally {
      loading.value = false
    }
  }

  async function fetchPost(id: number) {
    currentPost.value = await api.getPost(id)
  }

  async function addPost(data: { title: string; content: string; author: string; category: string }) {
    const post = await api.createPost(data)
    posts.value.unshift(post)
  }

  async function removePost(id: number) {
    await api.deletePost(id)
    posts.value = posts.value.filter(p => p.id !== id)
  }

  async function vote(id: number, direction: 'up' | 'down') {
    const result = await api.votePost(id, direction)
    const post = posts.value.find(p => p.id === id)
    if (post) post.votes = result.votes
    if (currentPost.value?.id === id) currentPost.value.votes = result.votes
  }

  async function addComment(postId: number, content: string, author: string) {
    const comment = await api.createComment(postId, { content, author })
    if (currentPost.value?.id === postId) {
      currentPost.value.comments = [...(currentPost.value.comments || []), comment]
      currentPost.value.commentsCount++
    }
  }

  function setCategory(category: string) {
    selectedCategory.value = category
    fetchPosts()
  }

  return { posts, currentPost, selectedCategory, loading, filteredPosts, fetchPosts, fetchPost, addPost, removePost, vote, addComment, setCategory }
})
