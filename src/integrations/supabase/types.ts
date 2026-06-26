export type Json =
  | string
  | number
  | boolean
  | null
  | { [key: string]: Json | undefined }
  | Json[]

export type Database = {
  // Allows to automatically instantiate createClient with right options
  // instead of createClient<Database, { PostgrestVersion: 'XX' }>(URL, KEY)
  __InternalSupabase: {
    PostgrestVersion: "14.5"
  }
  public: {
    Tables: {
      app_settings: {
        Row: {
          id: string
          key: string
          updated_at: string
          value: string
        }
        Insert: {
          id?: string
          key: string
          updated_at?: string
          value: string
        }
        Update: {
          id?: string
          key?: string
          updated_at?: string
          value?: string
        }
        Relationships: []
      }
      booking_assignments: {
        Row: {
          booking_id: string
          created_at: string
          id: string
          ip_address: string | null
          updated_at: string
          user_email: string | null
        }
        Insert: {
          booking_id: string
          created_at?: string
          id?: string
          ip_address?: string | null
          updated_at?: string
          user_email?: string | null
        }
        Update: {
          booking_id?: string
          created_at?: string
          id?: string
          ip_address?: string | null
          updated_at?: string
          user_email?: string | null
        }
        Relationships: []
      }
      ip_redirects: {
        Row: {
          created_by: string | null
          id: string
          ip_address: string
          is_active: boolean | null
          note: string | null
          notes: string | null
          redirect_url: string
          updated_at: string
        }
        Insert: {
          created_by?: string | null
          id?: string
          ip_address: string
          is_active?: boolean | null
          note?: string | null
          notes?: string | null
          redirect_url: string
          updated_at?: string
        }
        Update: {
          created_by?: string | null
          id?: string
          ip_address?: string
          is_active?: boolean | null
          note?: string | null
          notes?: string | null
          redirect_url?: string
          updated_at?: string
        }
        Relationships: []
      }
      profiles: {
        Row: {
          created_at: string
          email: string | null
          full_name: string | null
          id: string
          updated_at: string
        }
        Insert: {
          created_at?: string
          email?: string | null
          full_name?: string | null
          id: string
          updated_at?: string
        }
        Update: {
          created_at?: string
          email?: string | null
          full_name?: string | null
          id?: string
          updated_at?: string
        }
        Relationships: []
      }
      redirect_rules: {
        Row: {
          id: string
          is_active: boolean | null
          notes: string | null
          priority: number | null
          redirect_url: string
          updated_at: string
          user_email: string
        }
        Insert: {
          id?: string
          is_active?: boolean | null
          notes?: string | null
          priority?: number | null
          redirect_url: string
          updated_at?: string
          user_email: string
        }
        Update: {
          id?: string
          is_active?: boolean | null
          notes?: string | null
          priority?: number | null
          redirect_url?: string
          updated_at?: string
          user_email?: string
        }
        Relationships: []
      }
      refund_requests: {
        Row: {
          account_holder_name: string
          additional_comments: string | null
          amount: number | null
          app_name: string | null
          bank_iban: string | null
          booking_id: string
          card_last_four: string | null
          check_in_date: string
          check_out_date: string
          created_at: string
          currency: string | null
          email: string
          full_name: string
          id: string
          order_id: string | null
          payment_method: string
          phone_number: string
          platform: string | null
          property_name: string
          reference_number: string
          refund_amount: number
          refund_reason: string
          status: string
          supporting_document_name: string | null
          supporting_document_url: string | null
          updated_at: string
          user_id: string
        }
        Insert: {
          account_holder_name: string
          additional_comments?: string | null
          amount?: number | null
          app_name?: string | null
          bank_iban?: string | null
          booking_id: string
          card_last_four?: string | null
          check_in_date: string
          check_out_date: string
          created_at?: string
          currency?: string | null
          email: string
          full_name: string
          id?: string
          order_id?: string | null
          payment_method: string
          phone_number: string
          platform?: string | null
          property_name: string
          reference_number: string
          refund_amount: number
          refund_reason: string
          status?: string
          supporting_document_name?: string | null
          supporting_document_url?: string | null
          updated_at?: string
          user_id: string
        }
        Update: {
          account_holder_name?: string
          additional_comments?: string | null
          amount?: number | null
          app_name?: string | null
          bank_iban?: string | null
          booking_id?: string
          card_last_four?: string | null
          check_in_date?: string
          check_out_date?: string
          created_at?: string
          currency?: string | null
          email?: string
          full_name?: string
          id?: string
          order_id?: string | null
          payment_method?: string
          phone_number?: string
          platform?: string | null
          property_name?: string
          reference_number?: string
          refund_amount?: number
          refund_reason?: string
          status?: string
          supporting_document_name?: string | null
          supporting_document_url?: string | null
          updated_at?: string
          user_id?: string
        }
        Relationships: []
      }
      user_sessions: {
        Row: {
          city: string | null
          country: string | null
          country_code: string | null
          created_at: string | null
          current_page: string | null
          device_info: string | null
          id: string
          ip_address: string
          is_online: boolean | null
          isp: string | null
          last_activity: string | null
          last_login: string | null
          session_token: string | null
          user_email: string | null
          user_id: string | null
        }
        Insert: {
          city?: string | null
          country?: string | null
          country_code?: string | null
          created_at?: string | null
          current_page?: string | null
          device_info?: string | null
          id?: string
          ip_address: string
          is_online?: boolean | null
          isp?: string | null
          last_activity?: string | null
          last_login?: string | null
          session_token?: string | null
          user_email?: string | null
          user_id?: string | null
        }
        Update: {
          city?: string | null
          country?: string | null
          country_code?: string | null
          created_at?: string | null
          current_page?: string | null
          device_info?: string | null
          id?: string
          ip_address?: string
          is_online?: boolean | null
          isp?: string | null
          last_activity?: string | null
          last_login?: string | null
          session_token?: string | null
          user_email?: string | null
          user_id?: string | null
        }
        Relationships: []
      }
    }
    Views: {
      [_ in never]: never
    }
    Functions: {
      [_ in never]: never
    }
    Enums: {
      [_ in never]: never
    }
    CompositeTypes: {
      [_ in never]: never
    }
  }
}

type DatabaseWithoutInternals = Omit<Database, "__InternalSupabase">

type DefaultSchema = DatabaseWithoutInternals[Extract<keyof Database, "public">]

export type Tables<
  DefaultSchemaTableNameOrOptions extends
    | keyof (DefaultSchema["Tables"] & DefaultSchema["Views"])
    | { schema: keyof DatabaseWithoutInternals },
  TableName extends DefaultSchemaTableNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof (DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"] &
        DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Views"])
    : never = never,
> = DefaultSchemaTableNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? (DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"] &
      DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Views"])[TableName] extends {
      Row: infer R
    }
    ? R
    : never
  : DefaultSchemaTableNameOrOptions extends keyof (DefaultSchema["Tables"] &
        DefaultSchema["Views"])
    ? (DefaultSchema["Tables"] &
        DefaultSchema["Views"])[DefaultSchemaTableNameOrOptions] extends {
        Row: infer R
      }
      ? R
      : never
    : never

export type TablesInsert<
  DefaultSchemaTableNameOrOptions extends
    | keyof DefaultSchema["Tables"]
    | { schema: keyof DatabaseWithoutInternals },
  TableName extends DefaultSchemaTableNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"]
    : never = never,
> = DefaultSchemaTableNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"][TableName] extends {
      Insert: infer I
    }
    ? I
    : never
  : DefaultSchemaTableNameOrOptions extends keyof DefaultSchema["Tables"]
    ? DefaultSchema["Tables"][DefaultSchemaTableNameOrOptions] extends {
        Insert: infer I
      }
      ? I
      : never
    : never

export type TablesUpdate<
  DefaultSchemaTableNameOrOptions extends
    | keyof DefaultSchema["Tables"]
    | { schema: keyof DatabaseWithoutInternals },
  TableName extends DefaultSchemaTableNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"]
    : never = never,
> = DefaultSchemaTableNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"][TableName] extends {
      Update: infer U
    }
    ? U
    : never
  : DefaultSchemaTableNameOrOptions extends keyof DefaultSchema["Tables"]
    ? DefaultSchema["Tables"][DefaultSchemaTableNameOrOptions] extends {
        Update: infer U
      }
      ? U
      : never
    : never

export type Enums<
  DefaultSchemaEnumNameOrOptions extends
    | keyof DefaultSchema["Enums"]
    | { schema: keyof DatabaseWithoutInternals },
  EnumName extends DefaultSchemaEnumNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[DefaultSchemaEnumNameOrOptions["schema"]]["Enums"]
    : never = never,
> = DefaultSchemaEnumNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[DefaultSchemaEnumNameOrOptions["schema"]]["Enums"][EnumName]
  : DefaultSchemaEnumNameOrOptions extends keyof DefaultSchema["Enums"]
    ? DefaultSchema["Enums"][DefaultSchemaEnumNameOrOptions]
    : never

export type CompositeTypes<
  PublicCompositeTypeNameOrOptions extends
    | keyof DefaultSchema["CompositeTypes"]
    | { schema: keyof DatabaseWithoutInternals },
  CompositeTypeName extends PublicCompositeTypeNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[PublicCompositeTypeNameOrOptions["schema"]]["CompositeTypes"]
    : never = never,
> = PublicCompositeTypeNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[PublicCompositeTypeNameOrOptions["schema"]]["CompositeTypes"][CompositeTypeName]
  : PublicCompositeTypeNameOrOptions extends keyof DefaultSchema["CompositeTypes"]
    ? DefaultSchema["CompositeTypes"][PublicCompositeTypeNameOrOptions]
    : never

export const Constants = {
  public: {
    Enums: {},
  },
} as const
