export interface Order {
  id: number;
  customer_id: number;
  total_amount: number;
  status: string;
  created_at: string;
  updated_at: string;
  customer?: {
    id: number;
    name: string;
    email: string;
  };
  items?: OrderItem[];
  payment?: Payment;
  shipping?: Shipping;
  items_count?: number;
}

export interface OrderItem {
  id: number;
  order_id: number;
  product_id: number;
  quantity: number;
  price: number;
  product?: {
    id: number;
    name: string;
  };
}

export interface Payment {
  id: number;
  order_id: number;
  amount: number;
  payment_method: string;
  status: string;
  created_at: string;
}

export interface Shipping {
  id: number;
  order_id: number;
  address: string;
  city: string;
  postal_code: string | null;
  status: string;
  created_at: string;
}
