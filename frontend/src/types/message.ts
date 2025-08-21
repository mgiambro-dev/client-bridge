export interface Message {
  id: number;
  project_id: number;
  sender_id: number;
  sender_name?: string;
  sender_email?: string;
  body?: string;
  created_at: string;
  updated_at: string;
  attachments: {
    id: number;
    file_name: string;
    file_path: string;
    mime_type: string;
    size: number;
    url: string;
  }[];
}
