export interface Post {
  id: number
  title: string
  content: string
  author: string
  category: string
  votes: number
  createdAt: string
  commentsCount: number
  comments?: Comment[]
}

export interface Comment {
  id: number
  content: string
  author: string
  createdAt: string
  postId: number
}

export type Category = 'all' | 'RPG' | 'FPS' | 'Indie' | 'Sport' | 'Stratégie'
