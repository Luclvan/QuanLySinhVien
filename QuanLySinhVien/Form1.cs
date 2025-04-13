using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;
using System.Data.SqlClient;

namespace QuanLySinhVien
{
    public partial class Form1 : Form
    {
        public Form1()
        {
            InitializeComponent();
        }
        string chuoiketnoi = @"Data Source=DESKTOP-LSHDFJP\SQLEXPRESS;Initial Catalog=qlsv;Integrated Security=True;";
        string sql;
        SqlConnection ketnoi;
        SqlCommand thuchien;
        SqlDataReader doc;


 //     CSDL
 //     create database qlsv
 //     create table sv
 //         (
 //             masv nvarchar(20) primary key,
 //             ten nvarchar(20),
 //	            ngaysinh date,
 //             gioitinh nvarchar(20),
 //	            noisinhn nvarchar(20)
 //          );


        public void hienthi()
        {
            dataGridView1.Rows.Clear();
            sql = @"select masv, ten, ngaysinh, gioitinh, noisinh from sv";
            thuchien = new SqlCommand(sql, ketnoi);
            doc = thuchien.ExecuteReader();
            while (doc.Read())
            {
                dataGridView1.Rows.Add(
                doc["masv"].ToString(),
                doc["ten"].ToString(),
                Convert.ToDateTime(doc["ngaysinh"]).ToString("dd/MM/yyyy"),
                doc["gioitinh"].ToString(),
                doc["noisinh"].ToString()
                );
            }
            ketnoi.Close();
        }

        private void button1_Click(object sender, EventArgs e)
        {
            dataGridView1.Rows.Clear();
            ketnoi.Open();
            string sinhnhat = dtpNgaySinh.Value.ToString("dd/MM/yyyy");
            string gioiTinh = rbNam.Checked ? "Nam" : "Nu";

            sql = @"insert into sv(masv, ten, ngaysinh, gioitinh, noisinh) 
values (N'" + tbMaSV.Text + @"',N'" + tbHoTen.Text + @"',N'" + sinhnhat +@"',N'"+gioiTinh+@"',N'" +tbNoiSinh.Text +@"')";
            thuchien = new SqlCommand(sql, ketnoi);
            thuchien.ExecuteNonQuery();

            hienthi();
        }

        private void dataGridView1_CellClick(object sender, DataGridViewCellEventArgs e)
        {
            DataGridViewRow row= dataGridView1.Rows[e.RowIndex];
            tbMaSV.Text=row.Cells[0].Value.ToString();
            tbHoTen.Text = row.Cells[1].Value.ToString();
            dtpNgaySinh.Value = Convert.ToDateTime(row.Cells[2].Value);
            string gioitinh=row.Cells[3].Value.ToString();
            if (gioitinh == "Nam")
                rbNam.Checked = true;
            if(gioitinh=="Nữ")
                rbNu.Checked = true;
            tbNoiSinh.Text=row.Cells[4].Value.ToString();

        }

        private void button3_Click(object sender, EventArgs e)
        {
            dataGridView1.Rows.Clear();
            ketnoi.Open();
            sql = @"delete from sv where masv=N'" + tbMaSV.Text + @"'";
            thuchien=new SqlCommand(sql, ketnoi);
            thuchien.ExecuteNonQuery(); hienthi();

        }

        private void Form1_Load(object sender, EventArgs e)
        {
            ketnoi = new SqlConnection(chuoiketnoi);
            ketnoi.Open();

            hienthi();
        }

        private void button2_Click(object sender, EventArgs e)
        {
            dataGridView1.Rows.Clear();
            ketnoi.Open();
            string sinhnhat = dtpNgaySinh.Value.ToString("dd/MM/yyyy");
            string gioiTinh = rbNam.Checked ? "Nam" : "Nu";
            sql = @"update sv set 
        masv=N'" + tbMaSV.Text + @"',ten=N'" + tbHoTen.Text + @"',ngaysinh=N'" + sinhnhat + @"', gioitinh=N'" + gioiTinh + @"',noisinh=N'" + tbNoiSinh.Text + @"'
        where masv=N'" + tbMaSV.Text + @"'";
            thuchien = new SqlCommand(sql, ketnoi);
            thuchien.ExecuteNonQuery();
            hienthi();
        }

        private void button4_Click(object sender, EventArgs e)
        {
            dataGridView1.Rows.Clear();
            ketnoi.Open();
            sql = @"select * from sv where masv=N'" + tbMaSV.Text + @"'";
            thuchien =new SqlCommand(sql, ketnoi);
            thuchien.ExecuteNonQuery();
            doc = thuchien.ExecuteReader();
            while (doc.Read())
            {
                dataGridView1.Rows.Add(
                doc["masv"].ToString(),
                doc["ten"].ToString(),
                Convert.ToDateTime(doc["ngaysinh"]).ToString("dd/MM/yyyy"),
                doc["gioitinh"].ToString(),
                doc["noisinh"].ToString()
                );
            }
            ketnoi.Close();
        }
    }
}
