import axios from 'axios'
import type { Post, Comment } from '../types'

const api = axios.create({ baseURL: '/api' })

export const getPosts = (category?: string): Promise<Post[]> => {
  const params = category && category !== 'all' ? { category } : {}
  return api.get('/posts', { params }).then(r => r.data)
}

export const getPost = (id: number): Promise<Post> =>
  api.get(`/posts/${id}`).then(r => r.data)

export const createPost = (data: Omit<Post, 'id' | 'votes' | 'createdAt' | 'commentsCount'>): Promise<Post> =>
  api.post('/posts', data).then(r => r.data)

export const deletePost = (id: number): Promise<void> =>
  api.delete(`/posts/${id}`)

export const votePost = (id: number, direction: 'up' | 'down'): Promise<{ votes: number }> =>
  api.post(`/posts/${id}/vote`, { direction }).then(r => r.data)

export const createComment = (postId: number, data: { content: string; author: string }): Promise<Comment> =>
  api.post(`/posts/${postId}/comments`, data).then(r => r.data)

export const seedDatabase = (): Promise<void> =>
  api.post('/setup').then(r => r.data)
