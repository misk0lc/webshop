export interface Customer {
  id: number;
  name: string;
  email: string;
  city: string | null;
  phone?: string | null;
  address?: string | null;
  postal_code?: string | null;
  created_at?: string;
  updated_at?: string;
}
