export interface DashboardStats {
  total_customers: number;
  total_orders: number;
  total_revenue: number;
  recent_orders: RecentOrder[];
}

export interface RecentOrder {
  id: number;
  customer_name: string;
  created_at: string;
  total_amount: number;
  payment_status: string;
  shipping_status: string;
}
