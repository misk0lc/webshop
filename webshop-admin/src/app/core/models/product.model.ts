export interface Product {
  id: number;
  name: string;
  description: string | null;
  price: number;
  stock: number;
  category_id: number | null;
  image_url?: string | null;
  category?: Category;
  created_at?: string;
  updated_at?: string;
}

export interface Category {
  id: number;
  name: string;
}
